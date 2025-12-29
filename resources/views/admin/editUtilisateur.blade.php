<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Utilisateur - Plateforme Scientifique</title>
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
                <h2>✏️ Modifier un Utilisateur</h2>
                <p>Mettre à jour les informations de {{ $utilisateur->firstName }} {{ $utilisateur->lastName }}</p>
            </div>

            <div class="scientific-card">
                <div class="card-header-custom">
                    <h3 style="margin: 0;">Informations de l'utilisateur</h3>
                </div>
                <div class="p-4">
                    <form method="POST" action="{{ route('admin.utilisateurs.update', $utilisateur->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 form-group-scientific">
                                <label class="form-label-scientific">Prénom *</label>
                                <input type="text" name="firstName" class="form-control form-control-scientific" value="{{ old('firstName', $utilisateur->firstName) }}" required>
                                @error('firstName')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 form-group-scientific">
                                <label class="form-label-scientific">Nom *</label>
                                <input type="text" name="lastName" class="form-control form-control-scientific" value="{{ old('lastName', $utilisateur->lastName) }}" required>
                                @error('lastName')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group-scientific">
                            <label class="form-label-scientific">Email *</label>
                            <input type="email" name="email" class="form-control form-control-scientific" value="{{ old('email', $utilisateur->email) }}" required>
                            @error('email')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group-scientific">
                            <label class="form-label-scientific">Nouveau mot de passe</label>
                            <input type="password" name="password" class="form-control form-control-scientific" placeholder="Laisser vide pour ne pas changer">
                            @error('password')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group-scientific">
                                <label class="form-label-scientific">Grade</label>
                                <select name="grade" class="form-control form-control-scientific">
                                    <option value="">Aucun</option>
                                    <option value="Chercheur" {{ old('grade', $utilisateur->grade) == 'Chercheur' ? 'selected' : '' }}>Chercheur</option>
                                    <option value="Maître de conférences" {{ old('grade', $utilisateur->grade) == 'Maître de conférences' ? 'selected' : '' }}>Maître de conférences</option>
                                    <option value="Professeur des universités" {{ old('grade', $utilisateur->grade) == 'Professeur des universités' ? 'selected' : '' }}>Professeur des universités</option>
                                    <option value="Chargé de recherche" {{ old('grade', $utilisateur->grade) == 'Chargé de recherche' ? 'selected' : '' }}>Chargé de recherche</option>
                                    <option value="Directeur de recherche" {{ old('grade', $utilisateur->grade) == 'Directeur de recherche' ? 'selected' : '' }}>Directeur de recherche</option>
                                    <option value="Doctorant" {{ old('grade', $utilisateur->grade) == 'Doctorant' ? 'selected' : '' }}>Doctorant</option>
                                    <option value="Post-doctorant" {{ old('grade', $utilisateur->grade) == 'Post-doctorant' ? 'selected' : '' }}>Post-doctorant</option>
                                    <option value="Ingénieur" {{ old('grade', $utilisateur->grade) == 'Ingénieur' ? 'selected' : '' }}>Ingénieur</option>
                                </select>
                                @error('grade')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group-scientific">
                            <label class="form-label-scientific">Équipe</label>
                            <select name="equipe_id" class="form-control form-control-scientific">
                                <option value="">Aucune équipe</option>
                                @foreach($equipes as $equipe)
                                    <option value="{{ $equipe->id }}" {{ old('equipe_id', $utilisateur->equipe_id) == $equipe->id ? 'selected' : '' }}>
                                        {{ $equipe->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('equipe_id')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                            <a href="{{ route('admin.utilisateurs') }}" class="btn-scientific btn-scientific-secondary">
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

