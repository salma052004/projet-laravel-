<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Type de Publication - Plateforme Scientifique</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/scientific.css') }}">
</head>
<body>
    <!-- Header -->
    <header class="scientific-header">
        <div class="container">
            <h1><a href="{{ route('welcome') }}" style="color: white; text-decoration: none;">Plateforme web de gestion et de partage des publications scientifiques</a></h1>
            <nav>
                <ul class="nav-links">
                    @if(session('user_id'))
                        <li><a href="{{ route('admin.utilisateurs') }}">Utilisateurs</a></li>
                        <li><a href="{{ route('admin.equipes') }}">Équipes</a></li>
                        <li><a href="{{ route('admin.statistiques-equipes') }}">Statistiques Équipes</a></li>
                        <li><a href="{{ route('admin.types-publications') }}">Types Publications</a></li>
                    @endif
                    @if(session('user_id'))
                        <li><span style="color: rgba(255,255,255,0.8);">Bienvenue, {{ session('user_name') }}</span></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit" style="background: none; border: none; color: white; cursor: pointer; font-weight: 500; padding: 0.5rem 1rem; border-radius: 6px; transition: background-color 0.3s ease;" onmouseover="this.style.backgroundColor='rgba(255,255,255,0.2)'" onmouseout="this.style.backgroundColor='transparent'">
                                    Déconnexion
                                </button>
                            </form>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </header>

    <div class="main-container">
        <div class="container">
            <div class="page-header">
                <h2>✏️ Modifier un Type de Publication</h2>
                <p>Modifier les informations du type de publication</p>
            </div>

            <div class="scientific-card">
                <div class="card-header-custom">
                    <h3 style="margin: 0;">Informations du type de publication</h3>
                </div>
                <div class="p-4">
                    <form method="POST" action="{{ route('admin.types-publications.update', $type->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group-scientific">
                            <label class="form-label-scientific">Nom *</label>
                            <input type="text" name="nom" class="form-control form-control-scientific" value="{{ old('nom', $type->nom) }}" required>
                            @error('nom')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group-scientific">
                            <label class="form-label-scientific">Description</label>
                            <textarea name="description" class="form-control form-control-scientific" rows="3">{{ old('description', $type->description) }}</textarea>
                            @error('description')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="{{ route('admin.types-publications') }}" class="btn-scientific btn-scientific-secondary">
                                Annuler
                            </a>
                            <button type="submit" class="btn-scientific btn-scientific-primary">
                                💾 Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scientific.js') }}"></script>
</body>
</html>

