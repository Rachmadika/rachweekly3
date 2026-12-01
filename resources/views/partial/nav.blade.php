<nav class="navbar navbar-expand-lg bg-dark navbar-dark mb-3">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">RACH TI</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
            <li class="nav-item">
            <a class="nav-link {{ (($title ?? '') === "Home" ? 'active' : '') }}" aria-current="page" href="{{ route('home') }}">Home</a>
            </li>
            <li class="nav-item">
            <a class="nav-link {{ (($title ?? '') === "Berita" ? 'active' : '') }}" href="{{ route('berita.index') }}">Berita</a>
            </li>
            <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('mahasiswa') ? 'active' : '' }}" href="{{ route('mahasiswa') }}">Data Mahasiswa</a>
            </li>
            <li class="nav-item">
            <a class="nav-link {{ (($title ?? '') === "Profile" ? 'active' : '') }}" href="{{ route('profile') }}">Profil</a>
            </li>
            <li class="nav-item">
            <a class="nav-link {{ (($title ?? '') === "Kontak" ? 'active' : '') }}" href="{{ route('kontak') }}">Kontak</a>
            </li>
        </ul>
        </div>
    </div>
    </nav>
