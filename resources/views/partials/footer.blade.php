<footer class="lh-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="font-judul fs-4 text-white mb-1">Library<span style="color:var(--emas)">Hub</span></div>
                <p class="mb-0">{{ config('libraryhub.singkat') }}</p>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-white fw-semibold mb-2">Menu</div>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ route('beranda') }}#rak-buku">Rak Buku</a></li>
                    <li><a href="{{ route('beranda') }}#ruang-baca">Ruang Baca</a></li>
                    <li><a href="{{ route('beranda') }}#tentang">Tentang Kami</a></li>
                    <li><a href="{{ route('login') }}">Masuk Admin</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-3">
                <div class="text-white fw-semibold mb-2">Kontak</div>
                <ul class="list-unstyled mb-0">
                    <li>{{ config('libraryhub.alamat') }}</li>
                    <li>{{ config('libraryhub.email') }}</li>
                </ul>
            </div>
        </div>
        <div class="garis text-center">
            &copy; {{ date('Y') }} {{ config('libraryhub.nama') }} &middot; Project UAS Rekayasa Web, Universitas Pamulang
        </div>
    </div>
</footer>
