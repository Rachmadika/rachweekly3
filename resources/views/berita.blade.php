@extends('layouts.main')

@section('content')
    <div class="mt-4">
        <h1 class="mb-4">Halaman Berita</h1>

        @forelse ($beritas as $berita)
            <article class="mb-5 border-bottom pb-4">
                <h2>
                    <a href="{{ route('berita.show', $berita->slug) }}" class="text-decoration-none">
                        {{ $berita->judul }}
                    </a>
                </h2>
                <h5 class="text-muted">Oleh: {{ $berita->penulis }}</h5>
                <p>{{ \Illuminate\Support\Str::limit($berita->konten, 180) }}</p>
                <a href="{{ route('berita.show', $berita->slug) }}" class="text-decoration-none">
                    Baca selengkapnya..
                </a>
            </article>
        @empty
            <p class="text-center fs-4">Belum ada berita yang dipublikasikan.</p>
        @endforelse
    </div>
@endsection
