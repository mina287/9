<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinephile Hub - Movie Collection</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light py-5">

    <nav class="navbar navbar-dark bg-black mb-5 fixed-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger" href="{{ route('movies.index') }}">🎬 Cinephile Hub</a>
        </div>
    </nav>

    <div class="container mt-5">
        <header class="mb-4 text-center text-sm-start">
            <h2 class="fw-bold text-white border-bottom pb-2">Explore Movie Catalog</h2>
            <p class="text-muted">Your curated digital library of cinematic masterpieces.</p>
        </header>

        <div class="row g-4">
            @forelse($movies as $movie)
                <div class="col-xl-3 col-lg-4 col-md-6">
                    <div class="card h-100 bg-secondary bg-opacity-25 text-white border-0 shadow-sm rounded-3">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold text-truncate mb-1">{{ $movie->title }}</h5>
                            <p class="text-white-50 small mb-3">Dir: {{ $movie->director }}</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <span class="badge bg-danger">⭐ {{ $movie->rating }}</span>
                                <span class="text-muted small">{{ $movie->release_year }}</span>
                            </div>
                            <a href="{{ route('movies.show', $movie->id) }}" class="btn btn-outline-danger btn-sm w-100 mt-3 fw-semibold">View Details</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted fs-5">No movies found.</p>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>