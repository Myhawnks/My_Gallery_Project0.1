@extends('layout.app')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ auth()->user()->role_id == \App\Models\Role::ROLE_ADMIN ? 'Aduan Siswa' : 'Aduan' }}</h1>
    @if (isset(Auth()->user()->resident))
    <a href="/complaint/create" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Buat Aduan
    </a>
    @endif
</div>

@if(session('success'))
<script>
Swal.fire({
    title: "Berhasil",
    text: "{{ session()->get('success') }}",
    icon: "success"
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    title: "Terjadi Kesalahan",
    text: "{{ session()->get('error') }}",
    icon: "error"
});
</script>
@endif

<div class="row">
    <div class="col">
        <div class="card shadow">
            <div class="card-body">
                <table class="table table-responsive table-bordered table-hovered">
                    <thead>
                        <tr>
                            <th>No</th>
                            @if (auth()->user()->role_id == \App\Models\Role::ROLE_ADMIN)
                            <th>Nama Siswa</th>
                            @endif
                            <th>Judul</th>
                            <th>Isi Aduan</th>
                            <th>Status</th>
                            <th>Foto Bukti</th>
                            <th>Tanggal Laporan</th>
                            @if (isset(Auth()->user()->resident) && auth()->user()->role_id == 2)

                            @endif
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    @if (count($complaints) < 1) <tbody>
                        <tr>
                            <td colspan="11">
                                <p class="pt-3 text-center">Tidak ada data</p>
                            </td>
                        </tr>
                        </tbody>
                        @else
                        <tbody>
                            @foreach ($complaints as $item)
                            <tr>
                                <td>{{ $loop->iteration + $complaints->firstItem() -1 }}</td>
                                @if (auth()->user()->role_id == \App\Models\Role::ROLE_ADMIN)
                                <th>{{ $item->resident->name }}</th>
                                @endif
                                <td>{{ $item->title }}</td>
                                <td>{!! wordwrap($item->content, 50, "<br>\n") !!}</td>
                                <td><span class="badge badge-{{ $item->status_color }}">{{ $item->status_label }}</span>
                                </td>
                                <td>
                                    @if (isset($item->photo_proof))
                                    @php
                                    $filePath = 'storage/' . $item->photo_proof;
                                    @endphp
                                    <a href="{{ $filePath }}" target="_blank" rel="noopener noreferrer">
                                        <img src="{{ $filePath }}" alt="Foto Bukti" width="300">
                                    </a>
                                    @else
                                    Tidak ada foto
                                    @endif
                                </td>
                                <td>{{ $item->report_date_label }}</td>
                                <td>
                                    @if (auth()->user()->role_id == \App\Models\Role::ROLE_USER && isset(auth()->user()->resident) &&
                                    $item->status == 'new')
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        <a href="/complaint/{{ $item->id }}"
                                            class="d-inline-block btn btn-sm btn-warning">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#confirmationDelete-{{ $item->id }}">
                                            <i class="fas fa-eraser"></i>
                                        </button>
                                    </div>
                                    @elseif (auth()->user()->role_id == \App\Models\Role::ROLE_ADMIN)
                                    <div>
                                        <form id="formChangeStatus-{{ $item->id }}"
                                            action="/complaint/update-status/{{ $item->id }}" method="post">
                                            @csrf
                                            @method('POST')
                                            <div class="form-group">
                                                <select name="status" id="status" class="form-control"
                                                    style="min-width: 150px;"
                                                    oninput="document.getElementById('formChangeStatus-{{ $item->id  }}').submit();">
                                                    @foreach ([
                                                    (object) [
                                                    'label' => 'Baru',
                                                    'value' => 'new',
                                                    ],
                                                    (object) [
                                                    'label' => 'Sedang Diproses',
                                                    'value' => 'processing',
                                                    ],
                                                    (object) [
                                                    'label' => 'Selesai',
                                                    'value' => 'completed',
                                                    ],

                                                    ] as $status)
                                                    <option value="{{ $status->value }}" @selected($item->status ==
                                                        $status->value)>{{ $status->label }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </form>
                                    </div>
                                    @endif
                                </td>
                            </tr>

                            @include('pages.complaint.confirmation-delete')
                            @endforeach
                        </tbody>
                        @endif
                </table>
            </div>
        </div>
    </div>
</div>
@endsection