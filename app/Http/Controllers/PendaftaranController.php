<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class PendaftaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $spmb = Pendaftaran::first(); // ambil satu-satunya data, null kalau belum ada
        return view('admin.spmb.index', compact('spmb'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $spmb = Pendaftaran::first();

        $rules = [
            'nama'          => 'required|string|max:50',
            'tahun_ajaran'  => 'required|string|max:20',
            'jadwal_aktif'  => 'required|boolean',
            'tanggal_buka'  => 'required|date',
            'tanggal_tutup' => 'required|date|after:tanggal_buka',
            'kontak'        => 'required|string|regex:/^62[0-9]{9,13}$/',
            'keterangan'    => 'nullable|string',
            'gambar'        => $spmb ? 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120' : 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ];

        $messages = [
            'nama.required'          => 'Nama wajib diisi.',
            'nama.max'               => 'Nama tidak boleh lebih dari 50 karakter.',
            'tahun_ajaran.required'  => 'Tahun ajaran wajib diisi.',
            'tahun_ajaran.max'       => 'Tahun ajaran maksimal 20 karakter.',
            'tanggal_buka.required'  => 'Waktu buka pendaftaran wajib diisi.',
            'tanggal_buka.date'      => 'Format waktu buka pendaftaran tidak valid.',
            'tanggal_tutup.required' => 'Waktu tutup pendaftaran wajib diisi.',
            'tanggal_tutup.date'     => 'Format waktu tutup pendaftaran tidak valid.',
            'tanggal_tutup.after'    => 'Waktu tutup pendaftaran harus setelah waktu buka.',
            'kontak.required'        => 'Nomor kontak wajib diisi.',
            'kontak.regex'           => 'Format nomor telepon tidak valid.',
            'gambar.required'        => 'Poster wajib diunggah.',
            'gambar.image'           => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes'           => 'Format gambar harus berupa jpeg, png, jpg, atau webp.',
            'gambar.max'             => 'Ukuran poster maksimal 5MB.',
        ];

        $request->validate($rules, $messages);

        // Kalau belum ada data sama sekali, buat baru. Kalau sudah ada, pakai yang lama.
        if (!$spmb) {
            $spmb = new Pendaftaran();
        }

        $spmb->nama          = $request->nama;
        $spmb->tahun_ajaran  = $request->tahun_ajaran;
        $spmb->jadwal_aktif  = $request->boolean('jadwal_aktif');
        $spmb->tanggal_buka  = $request->tanggal_buka;
        $spmb->tanggal_tutup = $request->tanggal_tutup;
        $spmb->kontak        = $request->kontak;
        $spmb->keterangan    = $request->keterangan;

        if ($request->hasFile('gambar')) {
            // Hapus poster lama kalau ada (proses update)
            if ($spmb->gambar && File::exists(storage_path('app/public/spmb/' . $spmb->gambar))) {
                File::delete(storage_path('app/public/spmb/' . $spmb->gambar));
            }

            $file = $request->file('gambar');
            $filename = Str::slug($spmb->nama) . '-' . time() . '.webp';
            $directoryPath = storage_path('app/public/spmb');

            if (!File::isDirectory($directoryPath)) {
                File::makeDirectory($directoryPath, 0755, true);
            }

            $path = $directoryPath . '/' . $filename;
            $image = Image::decode($file->getRealPath());
            $image->cover(900, 1200, 'center');
            $image->save($path, 90, 'webp');
            $spmb->gambar = $filename;
        }

        $spmb->save();

        return redirect()->route('spmb.index')->with('success', 'Data & Jadwal SPMB berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $spmb = Pendaftaran::findOrFail($id);

        if ($spmb->gambar && File::exists(storage_path('app/public/spmb/' . $spmb->gambar))) {
            File::delete(storage_path('app/public/spmb/' . $spmb->gambar));
        }

        $spmb->delete();

        return redirect()->route('spmb.index')->with('success', 'Data SPMB berhasil dihapus.');
    }

    private function getSpmbStatus(?Pendaftaran $spmb): string
    {
        $sekarang = now();

        if (!$spmb || !$spmb->jadwal_aktif) {
            return 'nonaktif';
        } elseif ($spmb->tanggal_buka && $sekarang->lt($spmb->tanggal_buka)) {
            return 'belum_buka';
        } elseif ($spmb->tanggal_buka && $spmb->tanggal_tutup && $sekarang->between($spmb->tanggal_buka, $spmb->tanggal_tutup)) {
            return 'aktif';
        }

        return 'selesai';
    }

    public function spmbLanding()
    {
        $spmb = Pendaftaran::first();
        $status = $this->getSpmbStatus($spmb);

        return view('spmb.index', compact('spmb', 'status'));
    }

    public function spmbPendaftaran()
    {
        $spmb = Pendaftaran::first();
        $status = $this->getSpmbStatus($spmb);

        return view('spmb.pendaftaran', compact('spmb', 'status'));
    }

    public function toggleStatus(Request $request)
    {
        $request->validate([
            'jadwal_aktif' => 'required|boolean',
        ]);

        $spmb = Pendaftaran::firstOrCreate([]);
        $spmb->update([
            'jadwal_aktif' => $request->boolean('jadwal_aktif')
        ]);

        return response()->json([
            'success' => true,
            'jadwal_aktif' => $spmb->jadwal_aktif,
            'message' => $spmb->jadwal_aktif ? 'Status SPMB telah diaktifkan.' : 'Status SPMB telah dinonaktifkan.'
        ]);
    }
}
