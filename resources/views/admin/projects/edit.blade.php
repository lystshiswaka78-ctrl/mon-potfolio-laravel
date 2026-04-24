<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le projet : {{ $project->titre }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card shadow border-0">
                    <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center py-3">
                        <h2 class="h5 mb-0"><i class="fas fa-edit me-2"></i> Modifier le projet</h2>
                        <a href="{{ route('projects.index') }}" class="btn btn-sm btn-light shadow-sm">Annuler</a>
                    </div>
                    
                    <div class="card-body p-4">
                        <form action="{{ route('projects.update', $project->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="titre" class="form-label fw-bold">Titre du projet</label>
                                <input type="text" name="titre" id="titre" 
                                       class="form-control @error('titre') is-invalid @enderror" 
                                       value="{{ old('titre', $project->titre) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-bold">Description</label>
                                <textarea name="description" id="description" 
                                          class="form-control @error('description') is-invalid @enderror" 
                                          rows="5" required>{{ old('description', $project->description) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="lien_github" class="form-label fw-bold">Lien GitHub</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fab fa-github"></i></span>
                                        <input type="url" name="lien_github" id="lien_github" class="form-control" 
                                               value="{{ old('lien_github', $project->lien_github) }}" placeholder="https://github.com/...">
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="lien_live" class="form-label fw-bold">Lien démo (Live)</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-external-link-alt"></i></span>
                                        <input type="url" name="lien_live" id="lien_live" class="form-control" 
                                               value="{{ old('lien_live', $project->lien_live) }}" placeholder="https://mon-projet.com">
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-warning text-dark fw-bold py-2 shadow-sm">
                                    <i class="fas fa-check-circle me-1"></i> Mettre à jour le projet
                                </button>
                                <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary py-2">
                                    <i class="fas fa-times me-1"></i> Abandonner les changements
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <p class="text-center mt-4 text-muted small">ID du projet : #{{ $project->id }}</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>