<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Accueil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="keywords" content="Templates HTML Gratuits">
    <meta name="description" content="Templates HTML Gratuits">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Bootstrap Stylesheet -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('mainassets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Custom Stylesheet -->
    <link href="{{ asset('mainassets/css/style.css') }}" rel="stylesheet">
</head>

<body>

    <!-- Barre supérieure -->
    <div class="container-fluid">
        <div class="row align-items-center py-3 px-xl-5">
            <!-- Logo -->
            <div class="col-lg-3 d-none d-lg-block">
                <a href="#" class="text-decoration-none">
                    <h1 class="m-0 display-5 font-weight-semi-bold">
                        <span class="text-primary font-weight-bold border px-3 mr-1">F</span>riperie
                    </h1>
                </a>
            </div>
    
            <!-- Search Bar -->
            <div class="col-lg-6 col-12 text-center mb-3 mb-lg-0">
                <form action="/products/search" method="POST">
                    @csrf
                    <div class="input-group">
                        <input 
                            type="text" 
                            class="form-control" 
                            placeholder="Search for products" 
                            name="keywords" 
                            style="border: 1px solid #ddd; border-right: none;">
                        <div class="input-group-append">
                            <button class="btn btn-primary px-4" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Fin barre supérieure -->

    <div class="container-fluid">
        <div class="row border-top px-xl-5">
            <div class="col-12">
                <!-- Vérification de l'authentification -->
                @auth
                <div class="d-flex justify-content-end py-2">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <div class="dropdown-menu">
                            <a href="#!" class="dropdown-item"
                                onclick="event.preventDefault(); 
                    document.getElementById('logout-form').submit();">
                                <span data-feather="log-out"></span> Déconnexion
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>
                </div>
                @endauth
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container py-5">
            <div class="row">
                <div class="col-12 text-center">
                    <h1 class="text-danger">Compte bloqué par l'administrateur</h1>
                    <p>Veuillez contacter l'administration pour résoudre ce problème.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('mainassets/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Fichier JS Contact -->
    <script src="{{ asset('mainassets/mail/jqBootstrapValidation.min.js') }}"></script>
    <script src="{{ asset('mainassets/mail/contact.js') }}"></script>

    <!-- Fichier JS Principal -->
    <script src="{{ asset('mainassets/js/main.js') }}"></script>
</body>

</html>
