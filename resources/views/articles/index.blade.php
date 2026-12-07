@extends('layouts.app')
@section('title', 'Artikel')

@section('content')
<section class="page-header">
    <div class="container text-center">
        <h1 class="fw-bold">Artikel &amp; Berita</h1>
        <p class="mb-0">{{ $articles->total() }} artikel dari Anubiz Digital</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-4">
            @forelse ($articles as $article)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 service-card shadow-sm">
                        @if ($article->image)
                            <img src="{{ asset($article->image) }}" class="card-img-top" alt="{{ $article->title }}">
                        @endif
                        <div class="card-body d-flex flex-column p-4">
                            <span class="badge-cat align-self-start mb-3">{{ $article->category }}</span>
                            <h5 class="fw-bold">{{ $article->title }}</h5>
                            <p class="text-muted">{{ $article->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($article->content), 95) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                                <div class="small text-muted">{{ $article->published_at?->format('d M Y') }}</div>
                                <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-brand btn-sm">Baca</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">Belum ada artikel yang diterbitkan.</div>
            @endforelse
        </div>
        <div class="mt-4">{{ $articles->links() }}</div>
    </div>
</section>
@endsection
