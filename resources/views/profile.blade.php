@extends('layouts.main')

@section('content')
    <div class="text-center mt-5">
        <h1>Halaman Profil</h1>
        <p>Nama : {{ $jeneng ?? 'Rachmadika' }}</p>
        <p>NIM : {{ $nim ?? '13242520055' }}</p>
        <p>Prodi : {{ $prodi ?? 'Teknologi Informasi' }}</p>
        <img src="{{ asset('images/' . ($gambar ?? 'rach.png')) }}" width="200" alt="Foto {{ $jeneng ?? 'Rachmadika' }}" class="mx-auto d-block rounded-circle img-thumbnail">
    </div>
@endsection
