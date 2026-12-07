<div class="col-md-6 col-lg-4">
    <div class="card h-100 service-card shadow-sm">
        <img src="{{ asset($service->image) }}" class="card-img-top" alt="{{ $service->name }}">
        <div class="card-body d-flex flex-column p-4">
            <span class="badge-cat align-self-start mb-3">{{ $service->category }}</span>
            <h5 class="fw-bold">{{ $service->name }}</h5>
            <p class="text-muted">{{ \Illuminate\Support\Str::limit($service->description, 95) }}</p>
            <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top">
                <div>
                    <div class="small text-muted">Mulai dari</div>
                    <div class="price">Rp {{ number_format($service->price, 0, ',', '.') }}</div>
                </div>
                <a href="{{ route('services.show', $service->slug) }}" class="btn btn-brand btn-sm">Detail</a>
            </div>
        </div>
    </div>
</div>
