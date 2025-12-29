<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une Équipe - Plateforme Scientifique</title>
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
                <h2>✏️ Modifier une Équipe</h2>
                <p>Mettre à jour les informations de l'équipe {{ $equipe->name }}</p>
            </div>

            <div class="scientific-card">
                <div class="card-header-custom">
                    <h3 style="margin: 0;">Informations de l'équipe</h3>
                </div>
                <div class="p-4">
                    <form method="POST" action="{{ route('admin.equipes.update', $equipe->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group-scientific">
                            <label class="form-label-scientific">Nom de l'équipe *</label>
                            <input type="text" name="name" class="form-control form-control-scientific" value="{{ old('name', $equipe->name) }}" required>
                            @error('name')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group-scientific">
                            <label class="form-label-scientific">Chef d'équipe</label>
                            <select name="chef_equipe_id" class="form-control form-control-scientific">
                                <option value="">Aucun chef d'équipe</option>
                                @foreach($utilisateurs as $utilisateur)
                                    <option value="{{ $utilisateur->id }}" {{ old('chef_equipe_id', $equipe->chef_equipe_id) == $utilisateur->id ? 'selected' : '' }}>
                                        {{ $utilisateur->firstName }} {{ $utilisateur->lastName }}
                                        @if($utilisateur->grade)
                                            ({{ $utilisateur->grade }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('chef_equipe_id')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        @if($equipe->membres->count() > 0)
                            <div class="form-group-scientific mt-3">
                                <label class="form-label-scientific">Membres de l'équipe</label>
                                <div class="p-3" style="background: #f8f9fa; border-radius: 8px;">
                                    <ul style="list-style: none; padding: 0; margin: 0;">
                                        @foreach($equipe->membres as $membre)
                                            <li style="padding: 0.5rem 0; border-bottom: 1px solid #dee2e6;">
                                                <strong>{{ $membre->firstName }} {{ $membre->lastName }}</strong>
                                                @if($membre->grade)
                                                    <span class="badge-scientific badge-grade" style="margin-left: 0.5rem;">{{ $membre->grade }}</span>
                                                @endif
                                                @if($membre->email)
                                                    <small class="text-muted" style="margin-left: 0.5rem;">{{ $membre->email }}</small>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <small class="text-muted">Pour modifier les membres, allez dans la section "Utilisateurs" et modifiez leur équipe.</small>
                            </div>
                        @endif

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="{{ route('admin.equipes') }}" class="btn-scientific btn-scientific-secondary">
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

