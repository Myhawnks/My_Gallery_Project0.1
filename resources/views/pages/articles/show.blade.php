@extends('layout.app')

@section('title', 'Detail Artikel') 

@section('content') 

<div class="container my-4">
    <div class="row mb-3">
        <div class="col-12 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2">
            <h2 class="fw-bold mb-0">Detail Gambar</h2>
            <a class="btn btn-dark px-3 py-2" href="{{ route('articles.index') }}">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-3 p-md-4">
                    
                    {{-- Judul --}}
                    <div class="mb-3 text-center text-md-start">
                        <h4 class="fw-semibold text-primary">{{ $article->title }}</h4>
                    </div>

                    {{-- Konten --}}
                    <div class="mb-4">
                        <p class="text-muted mb-0" style="white-space: pre-line; font-size: 1rem; line-height: 1.6;">
                            {{ $article->content }}
                        </p>
                    </div>

                    {{-- Gambar --}}
                    @if($article->image)
                        <div class="mb-3 text-center">
                            <img src="{{ asset('image/'.$article->image) }}" 
                                 alt="{{ $article->title }}" 
                                 class="img-fluid rounded shadow-sm">
                        </div>
                    @else
                        <p class="text-muted fst-italic text-center">Tidak ada gambar</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
