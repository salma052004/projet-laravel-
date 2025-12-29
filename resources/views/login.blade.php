<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Plateforme Scientifique</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/scientific.css') }}">
    <style>
        .login-page-header {
            background: linear-gradient(135deg, #1a5490 0%, #2c7fb8 100%);
            color: white;
            padding: 1.5rem 0;
            text-align: center;
        }
        
        .login-page-header a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-page-header a:hover {
            text-decoration: underline;
        }
        
        .login-container {
            max-width: 500px;
            margin: 3rem auto;
        }
        
        .login-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.16);
            padding: 2.5rem;
            border-left: 4px solid var(--primary-color);
        }
        
        .login-title {
            color: var(--primary-color);
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            text-align: center;
        }
        
        .login-subtitle {
            color: var(--text-secondary);
            text-align: center;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>
    <!-- Simple Header for Login -->
    <div class="login-page-header">
        <div class="container">
            <a href="{{ route('welcome') }}">← Retour à l'accueil</a>
            <h2 style="margin: 1rem 0 0 0; font-size: 1.5rem;">Connexion à la Plateforme web de gestion et de partage des publications scientifiques</h2>
            <p style="margin: 0.5rem 0 0 0; opacity: 0.9; font-size: 0.95rem;">Gestion et partage des publications scientifiques</p>
        </div>
    </div>

    <div class="main-container">
        <div class="container login-container">
            <div class="login-card">
                <h2 class="login-title">🔐 Connexion</h2>
                <p class="login-subtitle">Authentifiez-vous pour accéder à votre espace</p>
                <p class="text-center" style="font-size: 0.85rem; color: #6c757d; margin-bottom: 1.5rem;">
                    Accès réservé aux administrateurs. Connectez-vous pour accéder au tableau de bord.
                </p>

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

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group-scientific">
                        <label class="form-label-scientific">Email *</label>
                        <input type="email" name="email" class="form-control form-control-scientific" 
                               value="{{ old('email') }}" required autofocus
                               placeholder="votre.email@exemple.com">
                    </div>

                    <div class="form-group-scientific">
                        <label class="form-label-scientific">Mot de passe *</label>
                        <input type="password" name="password" class="form-control form-control-scientific" 
                               required placeholder="Votre mot de passe">
                    </div>

                    <div class="alert alert-info" style="margin-top: 1.5rem; margin-bottom: 0; border-left: 4px solid #0d6efd;">
                        <div style="font-size: 0.9rem;">
                            <strong>ℹ️ Interface Administrateur :</strong>
                            <ul style="margin: 0.5rem 0 0 1.2rem; padding-left: 0;">
                                <li>Tableau de bord avec statistiques globales</li>
                                <li>Gestion des utilisateurs et équipes</li>
                                <li>Consultation et suivi des publications</li>
                                <li>Accès complet aux fonctionnalités de supervision</li>
                            </ul>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn-scientific btn-scientific-primary btn-lg">
                            Se connecter
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <p class="text-scientific-secondary">
                        Vous n'avez pas de compte ? 
                        <a href="{{ route('signup.create') }}" class="text-scientific-primary" style="text-decoration: none; font-weight: 600;">
                            Créer un compte
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scientific.js') }}"></script>
</body>
</html>

