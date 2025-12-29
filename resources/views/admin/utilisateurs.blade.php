<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - Plateforme Scientifique</title>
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
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2>👥 Gestion des Utilisateurs/Professeurs</h2>
                        <p>Gérer les professeurs, chercheurs et administrateurs</p>
                    </div>
                    <a href="{{ route('admin.utilisateurs.create') }}" class="btn-scientific btn-scientific-primary">
                        ➕ Ajouter un utilisateur
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>✅ Succès !</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>❌ Erreur !</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="scientific-card">
                <div class="card-header-custom">
                    <h3 style="margin: 0;">Liste des utilisateurs ({{ $utilisateurs->total() }})</h3>
                </div>
                <div class="p-4">
                    @if($utilisateurs->count() > 0)
                        <div class="table-responsive">
                            <table class="scientific-table">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Grade</th>
                                        <th>Rôle</th>
                                        <th>Équipe</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($utilisateurs as $utilisateur)
                                        <tr>
                                            <td><strong>{{ $utilisateur->firstName }} {{ $utilisateur->lastName }}</strong></td>
                                            <td>{{ $utilisateur->email }}</td>
                                            <td>
                                                @if($utilisateur->grade)
                                                    <span class="badge-scientific badge-grade">{{ $utilisateur->grade }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge-scientific badge-type">Administrateur</span>
                                            </td>
                                            <td>
                                                @if($utilisateur->equipe)
                                                    {{ $utilisateur->equipe->name }}
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.utilisateurs.edit', $utilisateur->id) }}" class="btn-scientific btn-scientific-primary" style="font-size: 0.85rem; padding: 0.4rem 0.8rem;">
                                                    ✏️ Modifier
                                                </a>
                                                <form method="POST" action="{{ route('admin.utilisateurs.destroy', $utilisateur->id) }}" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-scientific btn-scientific-danger" style="font-size: 0.85rem; padding: 0.4rem 0.8rem;">
                                                        🗑️ Supprimer
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $utilisateurs->links() }}
                        </div>
                    @else
                        <p class="text-scientific-secondary text-center">Aucun utilisateur trouvé.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scientific.js') }}"></script>
</body>
</html>

