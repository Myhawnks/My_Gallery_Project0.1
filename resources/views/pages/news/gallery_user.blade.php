@extends('layout.app')

@section('content')

<style>
.post-header h1 {
    font-weight: 700;
    font-size: 1.8rem;
    color: #2d3748;
}

.card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.card img {
    border-bottom: 2px solid rgba(0, 0, 0, 0.05);
    height: 220px;
    object-fit: cover;
    width: 100%;
}

.dropdown-toggle::after {
    display: none;
}

.dropdown-menu {
    border-radius: 12px;
    overflow: hidden;
}

.btn-upload {
    background: linear-gradient(45deg, #4e73df, #224abe);
    border: none;
    border-radius: 10px;
    color: #fff;
    font-weight: 600;
    transition: background 0.3s ease;
}

.btn-upload:hover {
    background: linear-gradient(45deg, #224abe, #1e3a8a);
}

.alert {
    border-radius: 12px;
}
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 post-header gap-3">
    <div>
        <h1>Berita Sekolah</h1>
        <p class="mb-0 text-muted">Bagikan informasi dan kabar terbaru dari sekolah Anda.</p>
    </div>
    <form action="{{ route('news.index') }}" method="GET" class="input-group"
        style="max-width: 340px; padding: 10px;">
        <input type="text" name="search" value="{{ request('search') }}"
            class="form-control bg-light border-0 shadow-sm rounded-start-pill" placeholder="Cari berita..."
            aria-label="Search" style="margin: 5px;">
        <button type="submit" class="btn btn-upload rounded-end-pill shadow-sm">
            <i class="bi bi-search"></i> Cari
        </button>
        <a href="{{ route('news.create') }}" class="btn btn-upload ms-2 shadow-sm" style="margin: 5px;">
            <i class="bi bi-upload"></i> Tambah Berita
        </a>
    </form>
</div>

{{-- Pesan sukses --}}
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

{{-- Pesan error --}}
@if (session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

{{-- Grid Card List --}}
<div class="row g-4 px-3">
    @forelse ($news as $item)
    <div class="col-lg-3 col-md-6 col-sm-12">
        <div class="card shadow-sm h-100 position-relative">
            @if($item->image)
                <img src="{{ asset('image/' . $item->image) }}" alt="{{ $item->title }}">
                <span class="badge bg-dark text-white position-absolute top-0 start-0 m-2 px-3 py-2 rounded-pill" style="opacity: 0.8;">
                    <i class="bi bi-person-circle"></i> {{ $item->user->name ?? 'Anonim' }}
                </span>
            @else
                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                    <span class="text-muted">Tidak ada gambar</span>
                </div>
            @endif

            <div class="card-body d-flex flex-column">
                <h5 class="card-title fw-bold text-dark">{{ $item->title }}</h5>
                <p class="card-text text-muted mb-3">
                    {{ Str::limit($item->content, 80) }}
                </p>

                <div class="mt-auto">
                    <div class="dropdown">
                        <button class="btn btn-outline-primary btn-sm rounded-pill" type="button"
                            id="dropdownMenuButton{{ $item->id }}" data-bs-toggle="dropdown" aria-expanded="false">
                            ⋮
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end"
                            aria-labelledby="dropdownMenuButton{{ $item->id }}">
                            <li>
                                <a class="dropdown-item" href="{{ route('news.show', $item->id) }}">
                                    <i class="bi bi-eye"></i> Lihat
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('news.edit', $item->id) }}">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                            </li>
                            <li>
                                <form action="{{ route('news.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted">
        Belum ada berita yang diupload.
    </div>
    @endforelse
</div>

<div class="mt-4 d-flex justify-content-center px-3">
    {{ $news->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            bootstrap.Alert.getOrCreateInstance(alert).close();
        }, 3000);
    });
});
</script>

@endsection
