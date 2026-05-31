<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $movie->title }} - Cinephile Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light py-5">

    <nav class="navbar navbar-dark bg-black mb-5 fixed-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger" href="{{ route('movies.index') }}">🎬 Cinephile Hub</a>
        </div>
    </nav>

    <div class="container mt-5" style="max-width: 750px;">
        <a href="{{ route('movies.index') }}" class="btn btn-outline-light btn-sm mb-4">← Back to Catalog</a>

        <div class="card bg-secondary bg-opacity-25 text-white border-0 rounded-3 shadow p-4 p-md-5">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <span class="text-danger uppercase fw-bold tracking-wider small">Movie Presentation</span>
                    <h1 class="display-5 fw-bold my-2 text-white">{{ $movie->title }}</h1>
                    <hr class="border-danger opacity-50 my-3">
                    
                    <dl class="row fs-5">
                        <dt class="col-sm-4 text-muted">Director:</dt>
                        <dd class="col-sm-8 fw-semibold">{{ $movie->director }}</dd>

                        <dt class="col-sm-4 text-muted">Release Year:</dt>
                        <dd class="col-sm-8">{{ $movie->release_year }}</dd>

                        <dt class="col-sm-4 text-muted">Rating Status:</dt>
                        <dd class="col-sm-8">
                            <span class="badge bg-warning text-dark px-3 py-2 fw-bold fs-6">★ {{ $movie->rating }} / 10</span>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

</body>
</html>