<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Mews\Purifier\Facades\Purifier;

class AgendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $agenda = Agenda::orderBy('tanggal_mulai', 'desc')->get();
        return view('admin.agenda.index', compact('agenda'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.agenda.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|string',
            'tempat' => 'required|string|max:255',
        ], [
            'judul.required' => 'Judul harus diisi.',
            'deskripsi.required' => 'Deskripsi harus diisi.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'tempat.required' => 'Tempat harus diisi.',
        ]);

        if (!$validated) {
            return redirect()->back()->withErrors($validated)->withInput();
        }

        // Pecah rentang tanggal dari Flatpickr menjadi tanggal_mulai dan tanggal_selesai
        $tanggalRange = explode(' to ', $request->input('tanggal'));
        $tanggalMulai = trim($tanggalRange[0]);
        $tanggalSelesai = isset($tanggalRange[1]) ? trim($tanggalRange[1]) : null;

        // Validasi agar tanggal mulai minimal hari ini dan tanggal selesai tidak boleh lebih kecil dari tanggal mulai
        Validator::make([
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
        ], [
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ], [
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh menggunakan tanggal yang sudah lewat.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ])->validate();

        $agenda = new Agenda();
        $agenda->judul = $request->input('judul');
        $agenda->tanggal_mulai = $tanggalMulai;
        $agenda->tanggal_selesai = $tanggalSelesai;
        $agenda->tempat = $request->input('tempat');
        $agenda->deskripsi = Purifier::clean($request->input('deskripsi'));

        if ($agenda->save()) {
            return redirect()->route('dm-agenda.index')->with('success', 'Data agenda berhasil ditambahkan.');
        } else {
            return redirect()->back()->with('error', 'Data agenda gagal ditambahkan.');
        }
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
        $agenda = Agenda::findOrFail($id);
        return view('admin.agenda.edit', compact('agenda'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal' => 'required|string',
            'tempat' => 'required|string|max:255',
        ], [
            'judul.required' => 'Judul harus diisi.',
            'deskripsi.required' => 'Deskripsi harus diisi.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'tempat.required' => 'Tempat harus diisi.',
        ]);

        if (!$validated) {
            return redirect()->back()->withErrors($validated)->withInput();
        }

        // Pecah rentang tanggal dari Flatpickr menjadi tanggal_mulai dan tanggal_selesai
        $tanggalRange = explode(' to ', $request->input('tanggal'));
        $tanggalMulai = trim($tanggalRange[0]);
        $tanggalSelesai = isset($tanggalRange[1]) ? trim($tanggalRange[1]) : null;

        $agenda = Agenda::findOrFail($id);

        // Batas minimal tanggal mengikuti tanggal mulai lama jika agenda sudah lewat/berjalan
        $batasMin = Carbon::parse($agenda->tanggal_mulai)->isPast() ? $agenda->tanggal_mulai : now()->format('Y-m-d');

        Validator::make([
            'tanggal_mulai'   => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
        ], [
            'tanggal_mulai'   => ['required', 'date', 'after_or_equal:' . $batasMin],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ], [
            'tanggal_mulai.after_or_equal'   => 'Tanggal mulai tidak boleh dimundurkan sebelum jadwal awal.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ])->validate();

        $agenda->judul = $request->input('judul');
        $agenda->tanggal_mulai = $tanggalMulai;
        $agenda->tanggal_selesai = $tanggalSelesai;
        $agenda->tempat = $request->input('tempat');
        $agenda->deskripsi = Purifier::clean($request->input('deskripsi'));

        if ($agenda->save()) {
            return redirect()->route('dm-agenda.index')->with('success', 'Data agenda berhasil diperbarui.');
        } else {
            return redirect()->back()->with('error', 'Data agenda gagal diperbarui.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $agenda = Agenda::findOrFail($id);

        if ($agenda->delete()) {
            return redirect()->route('dm-agenda.index')->with('success', 'Data agenda berhasil dihapus.');
        } else {
            return redirect()->back()->with('error', 'Data agenda gagal dihapus.');
        }
    }

    public function agendaLanding()
    {
        $agenda = Agenda::orderBy('tanggal_mulai', 'desc')->paginate(6);
        return view('event.index', compact('agenda'));
    }
}
