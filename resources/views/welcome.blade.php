<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue - Plateforme web de gestion et de partage des publications scientifiques</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/scientific.css') }}">
    <style>
        .welcome-hero {
            background: linear-gradient(135deg, #1a5490 0%, #2c7fb8 50%, #06a77d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .welcome-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="100" height="100" patternUnits="userSpaceOnUse"><path d="M 100 0 L 0 0 0 100" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }
        
        .welcome-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
            padding: 2rem;
        }
        
        .welcome-title {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
            animation: fadeInDown 0.8s ease-out;
        }
        
        .welcome-subtitle {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            opacity: 0.95;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }
        
        .welcome-description {
            font-size: 1.1rem;
            margin-bottom: 3rem;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0.9;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }
        
        .welcome-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }
        
        .welcome-btn {
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid white;
            display: inline-block;
        }
        
        .welcome-btn-primary {
            background: white;
            color: #1a5490;
        }
        
        .welcome-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            color: #1a5490;
        }
        
        .welcome-btn-outline {
            background: transparent;
            color: white;
        }
        
        .welcome-btn-outline:hover {
            background: white;
            color: #1a5490;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        
        .welcome-features {
            background: white;
            padding: 4rem 2rem;
            color: #1a1a1a;
        }
        
        .feature-card {
            text-align: center;
            padding: 2rem;
            border-radius: 12px;
            transition: transform 0.3s ease;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        
        .feature-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1a5490;
            margin-bottom: 1rem;
        }
        
        .feature-description {
            color: #6c757d;
            line-height: 1.6;
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @media (max-width: 768px) {
            .welcome-title {
                font-size: 2.5rem;
            }
            
            .welcome-subtitle {
                font-size: 1.2rem;
            }
            
            .welcome-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .welcome-btn {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="welcome-hero">
        <div class="welcome-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" style="max-width: 600px; margin: 0 auto 2rem; background: white; color: #06a77d; border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
                    <strong>✅ Succès !</strong> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            <h1 class="welcome-title">
                🔬 Plateforme web de gestion et de partage des publications scientifiques
            </h1>
            <p class="welcome-subtitle">
                Gérez vos équipes et publications en un seul endroit
            </p>
            <p class="welcome-description">
                Plateforme de gestion administrative pour la supervision des équipes de recherche 
                et le suivi des publications scientifiques.
            </p>
            <div class="welcome-buttons">
                <a href="#signup-section" class="welcome-btn welcome-btn-primary" onclick="showSignupSection()">
                    Créer un compte
                </a>
                <a href="#login-section" class="welcome-btn welcome-btn-outline" onclick="showLoginSection()">
                    J'ai déjà un compte
                </a>
            </div>
        </div>
    </section>

    <!-- Signup/Login Section -->
    <section id="auth-section" class="welcome-auth-section" style="background: white; padding: 4rem 2rem; display: none;">
        <div class="container">
            <div class="row justify-content-center">
                <!-- Signup Form -->
                <div id="signup-section" class="col-lg-6 mb-4" style="display: none;">
                    <div class="scientific-card" style="max-width: 600px; margin: 0 auto;">
                        <div class="card-header-custom">
                            <h3 style="margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                                📝 Inscription
                            </h3>
                        </div>
                        <div class="p-4">
                            <p class="text-scientific-secondary mb-4">
                                Créez votre compte pour accéder à toutes les fonctionnalités de la plateforme.
                            </p>
                            
                            @if($errors->any() && old('form_type') == 'signup')
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('signup.store') }}" id="signup-form">
                                @csrf
                                <input type="hidden" name="form_type" value="signup">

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


                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" class="btn-scientific btn-scientific-primary">
                                        S'inscrire
                                    </button>
                                    <a href="{{ route('signup.create') }}" class="btn btn-outline-primary text-center" style="text-decoration: none;">
                                        Formulaire complet →
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Login Form -->
                <div id="login-section" class="col-lg-6 mb-4" style="display: none;">
                    <div class="scientific-card" style="max-width: 600px; margin: 0 auto;">
                        <div class="card-header-custom">
                            <h3 style="margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                                🔐 Connexion
                            </h3>
                        </div>
                        <div class="p-4">
                            <p class="text-scientific-secondary mb-4">
                                Connectez-vous à votre compte pour accéder à votre espace.
                            </p>

                            @if($errors->any() && old('form_type') == 'login')
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login.submit') }}" id="login-form">
                                @csrf
                                <input type="hidden" name="form_type" value="login">

                                <div class="form-group-scientific">
                                    <label class="form-label-scientific">Email *</label>
                                    <input type="email" name="email" class="form-control form-control-scientific" 
                                           value="{{ old('email') }}" required autofocus>
                                </div>

                                <div class="form-group-scientific">
                                    <label class="form-label-scientific">Mot de passe *</label>
                                    <input type="password" name="password" class="form-control form-control-scientific" required>
                                </div>

                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" class="btn-scientific btn-scientific-primary">
                                        Se connecter
                                    </button>
                                    <a href="{{ route('login') }}" class="btn btn-outline-primary text-center" style="text-decoration: none;">
                                        Page de connexion complète →
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="welcome-features">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="text-scientific-primary" style="font-size: 2.5rem; font-weight: 600; margin-bottom: 1rem;">
                    Pourquoi nous choisir ?
                </h2>
                <p class="text-scientific-secondary" style="font-size: 1.2rem;">
                    Une plateforme complète pour la gestion de vos recherches scientifiques
                </p>
            </div>
            
            <div class="row mt-5">
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">👥</div>
                        <h3 class="feature-title">Gestion d'Équipes</h3>
                        <p class="feature-description">
                            Créez et gérez vos équipes de recherche. Organisez vos collaborateurs 
                            et suivez leurs contributions.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">📚</div>
                        <h3 class="feature-title">Bibliothèque de Publications</h3>
                        <p class="feature-description">
                            Publiez et partagez vos travaux scientifiques. Accédez à une vaste 
                            collection de publications et documents PDF.
                        </p>
                    </div>
                </div>
                
                <div class="col-md-4 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">📊</div>
                        <h3 class="feature-title">Statistiques et Rapports</h3>
                        <p class="feature-description">
                            Consultez des statistiques détaillées sur les publications, équipes 
                            et suivez les performances de votre laboratoire.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scientific.js') }}"></script>
    <script>
        function showSignupSection() {
            document.getElementById('auth-section').style.display = 'block';
            document.getElementById('signup-section').style.display = 'block';
            document.getElementById('login-section').style.display = 'none';
            
            // Scroll vers la section
            setTimeout(() => {
                document.getElementById('auth-section').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        }
        
        function showLoginSection() {
            document.getElementById('auth-section').style.display = 'block';
            document.getElementById('login-section').style.display = 'block';
            document.getElementById('signup-section').style.display = 'none';
            
            // Scroll vers la section
            setTimeout(() => {
                document.getElementById('auth-section').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        }
        
        // Afficher la section appropriée si on vient avec un hash dans l'URL
        document.addEventListener('DOMContentLoaded', function() {
            if (window.location.hash === '#signup-section') {
                showSignupSection();
            } else if (window.location.hash === '#login-section') {
                showLoginSection();
            }
            
        });
    </script>
</body>
</html>
