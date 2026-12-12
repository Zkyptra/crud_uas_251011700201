<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'jumlahJudul'    => Buku::count(),
            'jumlahEksemplar' => (int) Buku::sum('stok'),
            'jumlahKategori' => Buku::distinct()->count('kategori'),
            'jumlahPopuler'  => Buku::where('is_populer', true)->count(),
            'jumlahDipinjam' => Buku::where('status', 'Dipinjam')->count(),
            'jumlahPerawatan' => Buku::where('status', 'Dalam Perawatan')->count(),
            'terbaru'        => Buku::orderByDesc('id_buku')->limit(5)->get(),
        ]);
    }
}
