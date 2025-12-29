<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Plateforme Scientifique</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/scientific.css') }}">
    <style>
        .signup-page-header {
            background: linear-gradient(135deg, #1a5490 0%, #2c7fb8 100%);
            color: white;
            padding: 1.5rem 0;
            text-align: center;
        }
        
        .signup-page-header a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        
        .signup-page-header a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <!-- Simple Header for Signup -->
    <div class="signup-page-header">
        <div class="container">
            <a href="{{ route('welcome') }}">← Retour à l'accueil</a>
            <h2 style="margin: 1rem 0 0 0; font-size: 1.5rem;">Inscription à la Plateforme web de gestion et de partage des publications scientifiques</h2>
            <p style="margin: 0.5rem 0 0 0; opacity: 0.9; font-size: 0.95rem;">Créez votre compte administrateur</p>
        </div>
    </div>

    <div class="main-container">
        <div class="container signup-container">
            <div class="page-header">
                <h2>Création de Compte</h2>
                <p>Plateforme académique de gestion, suivi et partage des publications scientifiques</p>
                <p class="text-scientific-secondary" style="margin-top: 0.5rem; font-size: 0.9rem;">
                    Centralisez vos productions scientifiques, facilitez leur consultation et améliorez la visibilité de vos travaux de recherche
                </p>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('signup.store') }}" class="form-scientific">
                @csrf

                <!-- Section Utilisateur -->
                <div class="signup-section">
                    <h3>Informations Utilisateur</h3>
                    
                    <div class="row">
                        <div class="col-md-6 form-group-scientific">
                            <label class="form-label-scientific">Prénom *</label>
                            <input type="text" name="firstName" class="form-control form-control-scientific" 
                                   value="{{ old('firstName') }}" required>
                        </div>

                        <div class="col-md-6 form-group-scientific">
                            <label class="form-label-scientific">Nom *</label>
                            <input type="text" name="lastName" class="form-control form-control-scientific" 
                                   value="{{ old('lastName') }}" required>
                        </div>
                    </div>

                    <div class="form-group-scientific">
                        <label class="form-label-scientific">Email *</label>
                        <input type="email" name="email" class="form-control form-control-scientific" 
                               value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group-scientific">
                        <label class="form-label-scientific">Mot de passe *</label>
                        <input type="password" name="password" class="form-control form-control-scientific" required>
                    </div>

                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn-scientific btn-scientific-primary btn-lg">
                        Créer le compte et s'inscrire
                    </button>
                </div>

                <div class="text-center mt-4">
                    <p class="text-scientific-secondary">
                        Vous avez déjà un compte ? 
                        <a href="{{ route('login') }}" class="text-scientific-primary" style="text-decoration: none; font-weight: 600;">
                            Se connecter
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scientific.js') }}"></script>
</body>
</html>
