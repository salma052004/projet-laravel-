<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques des Équipes - Plateforme Scientifique</title>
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
                <div>
                    <h2>📊 Statistiques des Équipes</h2>
                    <p>Analyse et statistiques détaillées des équipes de recherche</p>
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
                    <h3 style="margin: 0;">Statistiques des équipes - Année {{ date('Y') }} ({{ $statistiques->total() }})</h3>
                </div>
                <div class="p-4">
                    @if($statistiques->count() > 0)
                        <div class="table-responsive">
                            <table class="scientific-table">
                                <thead>
                                    <tr>
                                        <th>Équipe</th>
                                        <th>Membres</th>
                                        <th>Publications Total</th>
                                        <th>Publications {{ date('Y') }}</th>
                                        <th>Projets</th>
                                        <th>Taux Productivité</th>
                                        <th>Détails</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($statistiques as $stat)
                                        <tr>
                                            <td><strong>{{ $stat->equipe->name }}</strong></td>
                                            <td>
                                                <span class="badge-scientific badge-type">{{ $stat->nombre_membres }}</span>
                                            </td>
                                            <td>
                                                <span class="badge-scientific badge-type">{{ $stat->nombre_publications_total }}</span>
                                            </td>
                                            <td>
                                                <span class="badge-scientific badge-year">{{ $stat->nombre_publications_annee }}</span>
                                            </td>
                                            <td>
                                                <span class="badge-scientific badge-grade">{{ $stat->nombre_projets }}</span>
                                            </td>
                                            <td>
                                                @if($stat->taux_productivite)
                                                    <span class="badge-scientific" style="background: linear-gradient(135deg, #06a77d 0%, #04d99d 100%);">
                                                        {{ number_format($stat->taux_productivite, 2) }}%
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn-scientific btn-scientific-primary" style="font-size: 0.85rem; padding: 0.4rem 0.8rem;" 
                                                        onclick="showDetails({{ $stat->id }}, '{{ $stat->equipe->name }}', {{ json_encode($stat->repartition_publications_par_type) }})">
                                                    📈 Voir détails
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $statistiques->links() }}
                        </div>
                    @else
                        <p class="text-scientific-secondary text-center">Aucune statistique disponible pour le moment.</p>
                        <p class="text-scientific-secondary text-center mt-2">
                            <small>Exécutez le seeder StatistiquesEquipeSeeder pour générer les statistiques.</small>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour les détails -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white;">
                    <h5 class="modal-title" id="detailsModalLabel">Détails des statistiques</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6 id="equipeName" class="mb-3"></h6>
                    <div id="repartitionDetails"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-scientific btn-scientific-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scientific.js') }}"></script>
    <script>
        function showDetails(id, equipeName, repartition) {
            document.getElementById('equipeName').textContent = 'Équipe: ' + equipeName;
            
            let repartitionHtml = '<h6>Répartition des publications par type:</h6><ul class="list-group">';
            if (repartition && Object.keys(repartition).length > 0) {
                for (let [type, nombre] of Object.entries(repartition)) {
                    repartitionHtml += `<li class="list-group-item d-flex justify-content-between align-items-center">
                        ${type}
                        <span class="badge-scientific badge-type">${nombre}</span>
                    </li>`;
                }
            } else {
                repartitionHtml += '<li class="list-group-item text-muted">Aucune donnée disponible</li>';
            }
            repartitionHtml += '</ul>';
            
            document.getElementById('repartitionDetails').innerHTML = repartitionHtml;
            
            const modal = new bootstrap.Modal(document.getElementById('detailsModal'));
            modal.show();
        }
    </script>
</body>
</html>

