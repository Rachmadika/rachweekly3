@extends('layouts.main')

@section('content')
    <div class="text-center mt-4">
        <h2>{{ $berita->judul }}</h2>
        <h5 class="text-muted">Penulis : {{ $berita->penulis }}</h5>
    </div>
    <div class="text-justify mt-4">
        <p>{!! nl2br(e($berita->konten)) !!}</p>
    </div>

    <a href="{{ route('berita.index') }}" class="text-decoration-none">&larr; Kembali ke daftar berita</a>
@endsection
