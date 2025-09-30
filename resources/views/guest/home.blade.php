<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Accueil</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Templates HTML Gratuits" name="keywords">
    <meta content="Templates HTML Gratuits" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('mainassets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('mainassets/css/style.css') }}" rel="stylesheet">
</head>

<body>
    @if (session('error'))
        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center mx-auto my-4 p-3"
            role="alert" style="max-width: 600px; border-radius: 8px;">
            <span class="fas fa-info-circle text-warning fs-4 me-3"></span>
            <p class="mb-0 flex-grow-1" style="line-height: 1.5;">{{ session('error') }}</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <!-- Barre supérieure -->
    @include('inc.guest.topbar')
    <!-- Fin barre supérieure -->

    <!-- Barre de navigation -->
    @include('inc.guest.navbar')
    <!-- Fin barre de navigation -->

    <!-- Carousel -->
    <div id="header-carousel" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active" style="height: 410px;">
                <img class="img-fluid" src="{{ asset('mainassets/img/carousel.png') }}" alt="Robe élégante">
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <div class="p-3" style="max-width: 700px;">
                        <h3 class="display-4 text-white font-weight-semi-bold mb-4">Fashionable Dress</h3>
                        <a href="/shop" class="btn btn-light py-2 px-3">Consulter Produits</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Fin Carousel -->

    <!-- Produits Start -->
    <div class="container-fluid pt-5">
        <div class="text-center mb-4">
            <h2 class="section-title px-5"><span class="px-2">Nos Produits</span></h2>
        </div>
        <div class="row px-xl-5 pb-3">
            @foreach ($produits->take(4) as $p)
                <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                    <div class="card product-item border-0 mb-4">
                        <div
                            class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                            <img class="img-fluid w-100" src="{{ asset('uploads') }}/{{ $p->photo }}" alt=""
                                style="width: 100%; height: 200px; object-fit: cover;">
                        </div>
                        <div class="card-body border-left border-right text-center p-0 pt-4 pb-3"
                            style="z-index: 10; position: relative;">
                            <h6 class="text-truncate mb-3">{{ $p->name }}</h6>
                            <div class="d-flex justify-content-center">
                                <h6>{{ $p->price }} TND</h6>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-between bg-light border">
                            <a href="/product/details/{{ $p->id }}" class="btn btn-sm text-dark p-0">
                                <i class="fas fa-eye text-primary mr-1"></i>Voir le détail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <!-- Bouton pour la page Shop -->
        <div class="text-center mt-4">
            <a href="/shop" class="btn btn-primary px-4 py-2">Voir tous les produits</a>
        </div>
    </div>
    <!-- Produits End -->

    <!-- Avantages -->
    <div class="container-fluid pt-5">
        <div class="row px-xl-5 pb-3">
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center border mb-4" style="padding: 30px;">
                    <h1 class="fa fa-check text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Produit de Qualité</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center border mb-4" style="padding: 30px;">
                    <h1 class="fa fa-shipping-fast text-primary m-0 mr-2"></h1>
                    <h5 class="font-weight-semi-bold m-0">Livraison Gratuite</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center border mb-4" style="padding: 30px;">
                    <h1 class="fas fa-exchange-alt text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Retour sous 14 Jours</h5>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-12 pb-1">
                <div class="d-flex align-items-center border mb-4" style="padding: 30px;">
                    <h1 class="fa fa-phone-volume text-primary m-0 mr-3"></h1>
                    <h5 class="font-weight-semi-bold m-0">Support 24/7</h5>
                </div>
            </div>
        </div>
    </div>
    <!-- Fin Avantages -->

    <!-- Pied de page -->
    @include('inc.guest.footer')
    <!-- Fin pied de page -->

    <!-- Bibliothèques JavaScript -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('mainassests/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('mainassests/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Fichier JS Contact -->
    <script src="{{ asset('mainassests/mail/jqBootstrapValidation.min.js') }}"></script>
    <script src="{{ asset('mainassests/mail/contact.js') }}"></script>

    <!-- Fichier JS Principal -->
    <script src="{{ asset('mainassests/js/main.js') }}"></script>
</body>

</html>
