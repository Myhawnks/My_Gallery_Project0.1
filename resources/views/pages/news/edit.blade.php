@extends('layout.app')

@section('title', 'Edit Berita')

@section('content')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">✏️ Edit Berita</h2>
        <a class="btn btn-dark px-4" href="{{ route('news.index') }}">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('news.update', $news->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Judul --}}
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Judul Berita:</label>
                    <input type="text" 
                           name="title" 
                           value="{{ old('title', $news->title) }}" 
                           class="form-control @error('title') is-invalid @enderror" 
                           id="title">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Konten --}}
                <div class="mb-3">
                    <label for="content" class="form-label fw-semibold">Isi Berita:</label>
                    <textarea name="content" rows="5" 
                              class="form-control @error('content') is-invalid @enderror" 
                              id="content">{{ old('content', $news->content) }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Gambar --}}
                <div class="mb-3">
                    <label for="image" class="form-label fw-semibold">Gambar Berita:</label>
                    @if($news->image)
                        <div class="mb-2">
                            <img src="{{ asset('image/'.$news->image) }}" 
                                 alt="Gambar Saat Ini" 
                                 class="img-thumbnail" 
                                 style="max-width: 200px;">
                        </div>
                    @endif
                    <input type="file" 
                           name="image" 
                           class="form-control @error('image') is-invalid @enderror" 
                           id="image">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tombol Simpan --}}
                <button type="submit" class="btn btn-primary px-4">
                    💾 Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
