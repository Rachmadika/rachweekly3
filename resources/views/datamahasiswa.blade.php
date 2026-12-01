@extends('layouts.backend')

@section('content')
    <div class="container text-center mt-4 mb-4">
        <h3>Data Mahasiswa</h3>
        <p class="text-muted">Daftar mahasiswa Program Studi Teknologi Informasi.</p>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <button type="button" class="btn-solid theme-success">Tambah +</button>
        <a href="{{ route('home') }}" class="btn-solid theme-primary">Kembali ke Halaman Utama</a>
    </div>

    <div class="border rounded overflow-hidden mt-4 table-responsive">
        <table class="table table-striped mb-0 align-middle" style="--bs-theme-bg-subtle: #ffffff; --bs-theme-fg: #212529; --bs-table-bg: #ffffff; --bs-table-color: #212529; --bs-table-border-color: #dee2e6;">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">NIM</th>
                    <th scope="col">Prodi</th>
                    <th scope="col">Email</th>
                    <th scope="col">No. HP</th>
                    <th scope="col">Foto</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($datas as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->nama }}</td>
                        <td>{{ $data->nim }}</td>
                        <td>{{ $data->prodi }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->nohp }}</td>
                        <td>
                            <img src="{{ asset($data->foto) }}"
                                 alt="Foto {{ $data->nama }}"
                                 width="56"
                                 height="56"
                                 class="rounded-circle"
                                 onerror="this.onerror=null;this.src='{{ asset('images/rach.png') }}';">
                        </td>
                        <td>
                            <button type="button" class="btn-solid theme-primary">Edit</button>
                            <button type="button" class="btn-solid theme-danger">Hapus</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada data mahasiswa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
