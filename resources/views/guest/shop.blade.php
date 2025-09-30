<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Nos Produits</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Modèles HTML Gratuits" name="keywords">
    <meta content="Modèles HTML Gratuits" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('mainassets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('mainassets/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <!-- Barre Supérieure -->
    @include('inc.guest.topbar')

    <!-- Navigation -->
    @include('inc.guest.navbar')

    <!-- En-tête de Page -->
    <div class="container-fluid bg-secondary mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 300px">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">Nos Produits</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="/">Accueil</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">Nos Produits</p>
            </div>
        </div>
    </div>

    <!-- Boutique -->
    <div class="container-fluid pt-5">
        <div class="row px-xl-5">
            <!-- Barre Latérale -->
            <div class="col-lg-3 col-md-12">
                <div class="border-bottom mb-4 pb-4">
                    <h5 class="font-weight-semi-bold mb-4">
                        <i class="fas fa-filter me-2"></i> Filtres
                    </h5>
                    <form method="GET" action="/products/Filtrage">
                        <!-- Filtrer par Prix -->
                        <div class="mb-4">
                            <h6><i class="fas fa-dollar-sign me-2"></i> Filtrer par Prix</h6>
                            <div class="d-flex align-items-center">
                                <input type="number" class="form-control" name="min_price" placeholder="Prix Min"
                                    value="{{ request('min_price') }}" style="width: 45%; margin-right: 5%;"
                                    aria-label="Prix minimum">
                                <input type="number" class="form-control" name="max_price" placeholder="Prix Max"
                                    value="{{ request('max_price') }}" style="width: 45%;" aria-label="Prix maximum">
                            </div>
                        </div>

                        <!-- Filtrer par Sexe -->
                        <div class="mb-4">
                            <h6><i class="fas fa-user me-2"></i> Filtrer par Sexe</h6>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sexe" value="Homme"
                                    id="sexeHomme" {{ request('sexe') == 'Homme' ? 'checked' : '' }}
                                    aria-labelledby="sexeHommeLabel">
                                <label class="form-check-label" for="sexeHomme" id="sexeHommeLabel">Homme</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sexe" value="Femme"
                                    id="sexeFemme" {{ request('sexe') == 'Femme' ? 'checked' : '' }}
                                    aria-labelledby="sexeFemmeLabel">
                                <label class="form-check-label" for="sexeFemme" id="sexeFemmeLabel">Femme</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sexe" value="Enfant"
                                    id="sexeEnfant" {{ request('sexe') == 'Enfant' ? 'checked' : '' }}
                                    aria-labelledby="sexeEnfantLabel">
                                <label class="form-check-label" for="sexeEnfant" id="sexeEnfantLabel">Enfant</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="sexe" value="Non spécifié"
                                    id="sexeNon spécifié" {{ request('sexe') == 'Non spécifié' ? 'checked' : '' }}
                                    aria-labelledby="sexeNon spécifiéLabel">
                                <label class="form-check-label" for="sexeNon spécifié" id="sexeEnfantLabel">Non
                                    spécifié</label>
                            </div>
                        </div>

                        <!-- Boutons Appliquer et Réinitialiser -->
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary btn-sm">Appliquer</button>
                            <a href="/shop" class="btn btn-secondary btn-sm">Réinitialiser</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Produits -->
            <div class="col-lg-9 col-md-12">
                <div class="row pb-3">
                    <div class="col-12 pb-1">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <!-- Barre de Recherche -->
                            <form action="/products/search" method="POST" class="w-75">
                                @csrf
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Rechercher des produits"
                                        name="keywords">
                                    <div class="input-group-append">
                                        <button type="submit" class="input-group-text bg-transparent text-primary">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </form>
                            <!-- Tri -->
                            <div class="dropdown ml-4">
                                <button class="btn border dropdown-toggle" type="button" id="triggerId"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Trier par
                                </button>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="triggerId">
                                    <a class="dropdown-item" href="#">Nouveautés</a>
                                    <a class="dropdown-item" href="#">Popularité</a>
                                    <a class="dropdown-item" href="#">Meilleure Note</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vérification si les produits filtrés sont vides -->
                    @if ($products->isEmpty())
                        <div class="col-12 text-center">
                            <p>Aucun produit ne correspond à vos critères de filtrage.</p>
                        </div>
                    @else
                        <!-- Cartes de Produit -->
                        @foreach ($products as $product)
                            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                                <div class="card product-item border-0">
                                    <div
                                        class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
                                        <img class="img-fluid w-100"
                                            src="{{ asset('uploads') }}/{{ $product->photo }}" alt=""
                                            style="width: 100%; height: 200px; object-fit: cover;">
                                    </div>
                                    <div class="card-body border-left border-right text-center p-0 pt-4 pb-3">
                                        <h6 class="text-truncate mb-3">{{ $product->name }}</h6>
                                        <div class="d-flex justify-content-center">
                                            <h6>{{ $product->price }}</h6>
                                        </div>
                                    </div>
                                    <div class="card-footer d-flex justify-content-between bg-light border">
                                        <a href="/product/details/{{ $product->id }}"
                                            class="btn btn-sm text-dark p-0"><i
                                                class="fas fa-eye text-primary mr-1"></i>Détails</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                    
                    <!-- Pagination -->
                    <div class="col-12 pb-1">
                        <div class="d-flex justify-content-center">
                            {!! $products->appends(request()->query())->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Pied de Page -->
    @include('inc.guest.footer')

    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('mainassests/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('mainassests/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('mainassests/mail/jqBootstrapValidation.min.js') }}"></script>
    <script src="{{ asset('mainassests/mail/contact.js') }}"></script>
    <script src="{{ asset('mainassests/js/main.js') }}"></script>
</body>

</html>
