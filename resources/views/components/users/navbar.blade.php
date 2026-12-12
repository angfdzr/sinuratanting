<nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">
    <a href="/" class="navbar-brand p-0">
        <h1 class="m-0" style="display: flex; align-items: center;">
            @foreach ($dataLogo as $logo)
                <img src="{{ asset('storage/' . $logo->file) }}" alt="Logo"
                    style="width: 50px; height: 50px; margin-right: 10px;">
            @endforeach
            Merak VTS
        </h1>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="fa fa-bars"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto py-0">

            <a href="/" class="nav-item nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>

            {{-- Profil --}}
            <div class="nav-item dropdown">
                <a href="#"
                    class="nav-link dropdown-toggle {{ request()->is('sejarah', 'visi-misi', 'tugas-fungsi', 'struktur-organisasi') ? 'active' : '' }}"
                    data-bs-toggle="dropdown">Profil</a>
                <div class="dropdown-menu m-0">
                    <a href="/sejarah" class="dropdown-item {{ request()->is('sejarah') ? 'active' : '' }}">Sejarah</a>
                    <a href="/visi-misi" class="dropdown-item {{ request()->is('visi-misi') ? 'active' : '' }}">Visi dan Misi</a>
                    <a href="/tugas-fungsi" class="dropdown-item {{ request()->is('tugas-fungsi') ? 'active' : '' }}">Tugas dan Fungsi</a>
                    <a href="/struktur-organisasi" class="dropdown-item {{ request()->is('struktur-organisasi') ? 'active' : '' }}">Struktur Organisasi</a>
                </div>
            </div>

            <a href="/dasar-hukum" class="nav-item nav-link {{ request()->is('dasar-hukum') ? 'active' : '' }}">Dasar Hukum</a>

            {{-- Publikasi --}}
            <div class="nav-item dropdown">
                <a href="#"
                    class="nav-link dropdown-toggle {{ request()->is('area-pelayanan', 'informasi-cuaca', 'tata-cara', 'syarat-layanan', 'berita', 'berita/*') ? 'active' : '' }}"
                    data-bs-toggle="dropdown">Publikasi</a>
                <div class="dropdown-menu m-0">
                    <a href="/area-pelayanan" class="dropdown-item {{ request()->is('area-pelayanan') ? 'active' : '' }}">Area Pelayanan</a>
                    <a href="/informasi-cuaca" class="dropdown-item {{ request()->is('informasi-cuaca') ? 'active' : '' }}">Informasi Cuaca Harian</a>
                    <a href="/tata-cara" class="dropdown-item {{ request()->is('tata-cara') ? 'active' : '' }}">Tata Cara Berlalu Lintas</a>
                    <a href="/syarat-layanan" class="dropdown-item {{ request()->is('syarat-layanan') ? 'active' : '' }}">Syarat Mendapatkan Layanan VTS</a>
                    <a href="/berita" class="dropdown-item {{ request()->is('berita', 'berita/*') ? 'active' : '' }}">Berita</a>
                </div>
            </div>

            {{-- Pelayanan --}}
            <div class="nav-item dropdown">
                <a href="#"
                    class="nav-link dropdown-toggle {{ request()->is('pnbp-rambu', 'sop') ? 'active' : '' }}"
                    data-bs-toggle="dropdown">Pelayanan</a>
                <div class="dropdown-menu m-0">
                    <a href="/pnbp-rambu" class="dropdown-item {{ request()->is('pnbp-rambu') ? 'active' : '' }}">PNBP Rambu</a>
                    <a href="/sop" class="dropdown-item {{ request()->is('sop') ? 'active' : '' }}">SOP</a>
                </div>
            </div>

            <a href="/produk" class="nav-item nav-link {{ request()->is('produk', 'produk/*') ? 'active' : '' }}">Produk</a>
            <a href="/contact" class="nav-item nav-link {{ request()->is('contact') ? 'active' : '' }}">Contact</a>
        </div>
    </div>
</nav>