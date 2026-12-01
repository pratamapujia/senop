<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Berita;
use App\Models\Testimoni;

// use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        $agenda = Agenda::where(function ($query) {
            $query->whereDate('tanggal_selesai', '>=', now())
                ->orWhere(function ($q) {
                    $q->whereNull('tanggal_selesai')
                        ->whereDate('tanggal_mulai', '>=', now());
                });
        })->orderBy('tanggal_mulai', 'asc')->get();
        $query = Berita::with('author')->where('status', 'published');
        $berita = $query->orderBy('created_at', 'desc')->take(4)->get();
        $testimoni = Testimoni::orderBy('created_at', 'desc')->take(6)->get();
        return view('index', compact('agenda', 'berita', 'testimoni'));
    }
}
