<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\View\View;

/** Halaman PUBLIK (tanpa login): beranda satu halaman + detail buku. */
class BerandaController extends Controller
{
    public function index(): View
    {
        $semuaBuku = Buku::orderByDesc('id_buku')->get();

        // "Populer Minggu Ini": buku bertanda populer; jika belum ada, pakai buku terbaru.
        $populer = $semuaBuku->where('is_populer', true)->take(5)->values();
        if ($populer->isEmpty()) {
            $populer = $semuaBuku->take(5)->values();
        }

        return view('publik.beranda', [
            'semuaBuku'    => $semuaBuku,
            'populer'      => $populer,
            'kategoriList' => $semuaBuku->pluck('kategori')->unique()->sort()->values(),
            'statistik'    => [
                'judul'     => $semuaBuku->count(),
                'penulis'   => $semuaBuku->pluck('penulis')->unique()->count(),
                'penerbit'  => $semuaBuku->pluck('penerbit')->unique()->count(),
                'eksemplar' => $semuaBuku->sum('stok'),
            ],
        ]);
    }

    public function detail(Buku $buku): View
    {
        $terkait = Buku::where('kategori', $buku->kategori)
            ->where('id_buku', '!=', $buku->id_buku)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('publik.detail', compact('buku', 'terkait'));
    }
}
