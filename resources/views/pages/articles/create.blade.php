@extends('layout.app')

@section('title', 'Buat Postingan')

@section('content')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">📝 Buat Postingan</h2>
        <a class="btn btn-dark px-4" href="{{ route('articles.index') }}">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Title --}}
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold">Judul:</label>
                    <input type="text" 
                           name="title" 
                           value="{{ old('title') }}" 
                           class="form-control @error('title') is-invalid @enderror" 
                           id="title">
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Content --}}
                <div class="mb-3">
                    <label for="content" class="form-label fw-semibold">Konten:</label>
                    <textarea name="content" rows="5" 
                              class="form-control @error('content') is-invalid @enderror" 
                              id="content">{{ old('content') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Image --}}
                <div class="mb-3">
                    <label for="image" class="form-label fw-semibold">Gambar:</label>
                    <input type="file" 
                           name="image" 
                           class="form-control @error('image') is-invalid @enderror" 
                           id="image">
                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-upload"></i> Upload
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
