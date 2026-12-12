<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Support\BerkasGambar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * CRUD Data Buku Perpustakaan (halaman admin).
 * Fungsi sesuai soal: index, create, show, store, edit, update, destroy.
 */
class BukuController extends Controller
{
    /** READ - daftar semua buku (tabel DataTables). */
    public function index(): View
    {
        $bukus = Buku::orderByDesc('id_buku')->get();

        return view('admin.buku.index', [
            'bukus'        => $bukus,
            'kategoriList' => $bukus->pluck('kategori')->unique()->sort()->values(),
            'hitung'       => [
                'total'     => $bukus->count(),
                'tersedia'  => $bukus->where('status', 'Tersedia')->count(),
                'dipinjam'  => $bukus->where('status', 'Dipinjam')->count(),
                'perawatan' => $bukus->where('status', 'Dalam Perawatan')->count(),
            ],
        ]);
    }

    /** CREATE - form tambah buku. */
    public function create(): View
    {
        return view('admin.buku.create', ['daftarKategori' => $this->daftarKategori()]);
    }

    /** CREATE - simpan buku baru. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan(gambarWajib: true), $this->pesan(), $this->atribut());

        $data['is_populer'] = $request->boolean('is_populer');
        $data['gambar'] = BerkasGambar::simpan($request->file('gambar'), 'buku');

        Buku::create($data);

        return redirect()->route('admin.buku.index')->with('success', 'Data buku berhasil ditambahkan.');
    }

    /** READ - detail satu buku. */
    public function show(Buku $buku): View
    {
        return view('admin.buku.show', compact('buku'));
    }

    /** UPDATE - form edit. */
    public function edit(Buku $buku): View
    {
        return view('admin.buku.edit', [
            'data'           => $buku,
            'daftarKategori' => $this->daftarKategori(),
        ]);
    }

    /** UPDATE - simpan perubahan. */
    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $data = $request->validate($this->aturan(gambarWajib: false), $this->pesan(), $this->atribut());

        $data['is_populer'] = $request->boolean('is_populer');

        if ($request->hasFile('gambar')) {
            BerkasGambar::hapus($buku->gambar);                       // hapus sampul lama
            $data['gambar'] = BerkasGambar::simpan($request->file('gambar'), 'buku');
        } else {
            unset($data['gambar']);                                   // sampul tidak diganti
        }

        $buku->update($data);

        return redirect()->route('admin.buku.index')->with('success', 'Data buku berhasil diubah.');
    }

    /** DELETE - hapus buku (beserta file sampul uploadnya). */
    public function destroy(Buku $buku): RedirectResponse
    {
        BerkasGambar::hapus($buku->gambar);
        $buku->delete();

        return redirect()->route('admin.buku.index')->with('success', 'Data buku berhasil dihapus.');
    }

    // ---------------------------------------------------------------- pembantu

    private function daftarKategori()
    {
        return collect(['Novel', 'Sastra', 'Pengembangan Diri', 'Sejarah', 'Teknologi', 'Pendidikan'])
            ->merge(Buku::query()->distinct()->pluck('kategori'))
            ->unique()
            ->sort()
            ->values();
    }

    /** Aturan validasi (dipakai store & update). */
    private function aturan(bool $gambarWajib): array
    {
        return [
            'gambar'       => [$gambarWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'judul_buku'   => ['required', 'string', 'max:255'],
            'penulis'      => ['required', 'string', 'max:255'],
            'penerbit'     => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'min:1000', 'max:' . (date('Y') + 1)],
            'kategori'     => ['required', 'string', 'max:100'],
            'status'       => ['required', Rule::in(Buku::STATUS)],
            'sinopsis'     => ['nullable', 'string', 'max:3000'],
            'stok'         => ['required', 'integer', 'min:0', 'max:100000'],
        ];
    }

    private function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'image'    => ':attribute harus berupa file gambar.',
            'mimes'    => ':attribute harus berformat JPG, JPEG, PNG, atau WEBP.',
            'uploaded' => ':attribute gagal diunggah. Pastikan ukuran file tidak lebih dari 2 MB.',
            'gambar.max'       => 'Ukuran gambar maksimal 2 MB.',
            'max.string'       => ':attribute maksimal :max karakter.',
            'tahun_terbit.min' => 'Tahun terbit minimal :min.',
            'tahun_terbit.max' => 'Tahun terbit maksimal :max.',
            'status.in'        => 'Status yang dipilih tidak valid.',
            'stok.min'         => 'Stok tidak boleh kurang dari 0.',
            'stok.max'         => 'Stok maksimal :max.',
        ];
    }

    private function atribut(): array
    {
        return [
            'gambar'       => 'Gambar sampul',
            'judul_buku'   => 'Judul buku',
            'penulis'      => 'Penulis',
            'penerbit'     => 'Penerbit',
            'tahun_terbit' => 'Tahun terbit',
            'kategori'     => 'Kategori',
            'status'       => 'Status',
            'sinopsis'     => 'Sinopsis',
            'stok'         => 'Stok',
        ];
    }
}
