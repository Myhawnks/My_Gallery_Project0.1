@extends('layout.app')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Siswa</h1>

    <a href="/resident/create" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah
    </a>

</div>

<div class="row">
    <div class="col">
        <div class="card shadow">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form action="{{ route('resident.index') }}" method="GET" class="d-flex">
                            <input type="text" name="search" class="form-control me-2"
                                placeholder="Cari Nama atau NISN..." value="{{ request('search') }}">
                            <button class="btn btn-primary">Cari</button>
                        </form>
                    </div>
                </div>

                <table class="table table-responsive table-bordered table-hovered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NISN</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Tempat, Tanggal Lahir</th>
                            <th>Alamat</th>
                            <th>Agama</th>
                            <th>Telephone</th>
                            <th>Status Siswa</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    @if (count($residents) < 1) <tbody>
                        <tr>
                            <td colspan="11">
                                <p class="pt-3 text-center">Tidak ada data</p>
                            </td>
                        </tr>
                        </tbody>
                        @else
                        <tbody>
                            @foreach ($residents as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nisn }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->gender }}</td>
                                <td>{{ $item->birth_place }}, {{ $item->birth_date }}</td>
                                <td>{{ $item->address }}</td>
                                <td>{{ $item->religion }}</td>
                                <td>{{ $item->phone }}</td>
                                <td>{{ $item->status }}</td>
                                <td>
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        <a href="/resident/{{ $item->id }}"
                                            class="d-inline-block btn btn-sm btn-warning">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#confirmationDelete-{{ $item->id }}">
                                            <i class="fas fa-eraser"></i>
                                        </button>
                                        @if (!is_null($item->user_id))
                                        <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal"
                                            data-bs-target="#detailAccount-{{ $item->id }}">
                                            Lihat Akun
                                        </button>
                                        @include('pages.resident.detail-account')
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            @include('pages.resident.confirmation-delete')
                            @endforeach
                        </tbody>
                        @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection