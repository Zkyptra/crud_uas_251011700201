{{-- Isi form buku. $data = model saat edit, null saat tambah. --}}
<div class="row g-4">
    <div class="col-lg-3">
        <label class="form-label fw-semibold">Gambar Sampul @unless ($data)<span class="text-danger">*</span>@endunless</label>
        <div class="mb-2">
            <img id="preview-gambar" src="{{ $data?->gambar_url }}" alt="Pratinjau sampul"
                class="preview-sampul {{ $data ? '' : 'd-none' }}">
        </div>
        <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" data-preview="preview-gambar"
            class="form-control @error('gambar') is-invalid @enderror">
        <div class="form-text">JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
            @if ($data) Kosongkan jika tidak ingin mengganti. @endif</div>
        @error('gambar') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
    </div>

    <div class="col-lg-9">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">ID Buku</label>
                <input type="text" class="form-control" value="{{ $data ? $data->kode : 'Dibuat otomatis' }}" disabled>
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Judul Buku <span class="text-danger">*</span></label>
                <input type="text" name="judul_buku" value="{{ old('judul_buku', $data->judul_buku ?? '') }}"
                    class="form-control @error('judul_buku') is-invalid @enderror" placeholder="mis. Laskar Pelangi">
                @error('judul_buku') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Penulis <span class="text-danger">*</span></label>
                <input type="text" name="penulis" value="{{ old('penulis', $data->penulis ?? '') }}"
                    class="form-control @error('penulis') is-invalid @enderror">
                @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Penerbit <span class="text-danger">*</span></label>
                <input type="text" name="penerbit" value="{{ old('penerbit', $data->penerbit ?? '') }}"
                    class="form-control @error('penerbit') is-invalid @enderror">
                @error('penerbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Tahun Terbit <span class="text-danger">*</span></label>
                <input type="number" name="tahun_terbit" min="1000" max="{{ date('Y') + 1 }}"
                    value="{{ old('tahun_terbit', $data->tahun_terbit ?? '') }}"
                    class="form-control @error('tahun_terbit') is-invalid @enderror" placeholder="{{ date('Y') }}">
                @error('tahun_terbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <input type="text" name="kategori" list="daftar-kategori" value="{{ old('kategori', $data->kategori ?? '') }}"
                    class="form-control @error('kategori') is-invalid @enderror" placeholder="Pilih atau ketik baru">
                <datalist id="daftar-kategori">
                    @foreach ($daftarKategori as $kategori)
                        <option value="{{ $kategori }}">
                    @endforeach
                </datalist>
                @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="">Pilih status</option>
                    @foreach (\App\Models\Buku::STATUS as $status)
                        <option value="{{ $status }}" @selected(old('status', $data->status ?? 'Tersedia') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-2">
                <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                <input type="number" name="stok" min="0" value="{{ old('stok', $data->stok ?? 1) }}"
                    class="form-control @error('stok') is-invalid @enderror">
                @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Sinopsis <span class="text-muted fw-normal">(opsional)</span></label>
                <textarea name="sinopsis" rows="4" class="form-control @error('sinopsis') is-invalid @enderror"
                    placeholder="Ringkasan singkat isi buku">{{ old('sinopsis', $data->sinopsis ?? '') }}</textarea>
                @error('sinopsis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_populer" id="is_populer" value="1"
                        @checked(old('is_populer', $data->is_populer ?? false))>
                    <label class="form-check-label" for="is_populer">Tampilkan di bagian "Populer Minggu Ini" pada beranda</label>
                </div>
            </div>
        </div>
    </div>
</div>

<hr class="my-4">
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-marun px-4">Simpan</button>
    <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary">Kembali</a>
</div>
