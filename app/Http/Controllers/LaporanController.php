<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Barryvdh\DomPDF\Facade\Pdf;

/** Laporan data buku dalam bentuk PDF (DomPDF): cetak di browser atau unduh. */
class LaporanController extends Controller
{
    /** Buka PDF di tab baru (untuk dicetak). */
    public function cetak()
    {
        return $this->buatPdf()->stream('laporan-data-buku.pdf');
    }

    /** Unduh file PDF. */
    public function unduh()
    {
        return $this->buatPdf()->download('laporan-data-buku-' . now()->format('Ymd') . '.pdf');
    }

    private function buatPdf()
    {
        $bukus = Buku::orderBy('kategori')->orderBy('judul_buku')->get();

        return Pdf::loadView('admin.laporan.pdf-buku', [
            'bukus'     => $bukus,
            'totalStok' => $bukus->sum('stok'),
        ])->setPaper('a4', 'landscape');
    }
}
