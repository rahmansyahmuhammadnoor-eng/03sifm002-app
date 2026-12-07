@extends('layouts.app')
@section('title', $article->title)

@section('content')
<section class="page-header">
    <div class="container text-center">
        <span class="badge-cat">{{ $article->category }}</span>
        <h1 class="fw-bold mt-3">{{ $article->title }}</h1>
        <p class="mb-0">{{ $article->published_at?->format('d F Y') }}</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if ($article->image)
                    <img src="{{ asset($article->image) }}" class="img-fluid rounded shadow-sm mb-4" alt="{{ $article->title }}">
                @endif
                @if ($article->excerpt)
                    <p class="lead text-muted">{{ $article->excerpt }}</p>
                @endif
                <div style="white-space: pre-line;">{{ $article->content }}</div>
                <div class="mt-5">
                    <a href="{{ route('articles.index') }}" class="btn btn-brand">&larr; Kembali ke Artikel</a>
                </div>
            </div>
        </div>

        @if ($related->count())
            <div class="mt-5">
                <h3 class="section-title mb-4">Artikel Terkait</h3>
                <div class="row g-4">
                    @foreach ($related as $rel)
                        <div class="col-md-4">
                            <div class="card h-100 service-card shadow-sm">
                                @if ($rel->image)
                                    <img src="{{ asset($rel->image) }}" class="card-img-top" alt="{{ $rel->title }}">
                                @endif
                                <div class="card-body d-flex flex-column p-4">
                                    <span class="badge-cat align-self-start mb-3">{{ $rel->category }}</span>
                                    <h5 class="fw-bold">{{ $rel->title }}</h5>
                                    <div class="mt-auto pt-3">
                                        <a href="{{ route('articles.show', $rel->slug) }}" class="btn btn-brand btn-sm">Baca</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
