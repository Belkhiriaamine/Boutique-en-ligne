<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Details</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Modèles HTML gratuits" name="keywords">
    <meta content="Modèles HTML gratuits" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Bibliothèques Stylesheet -->
    <link href="{{ asset('mainassets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Styles personnalisés de Bootstrap -->
    <link href="{{ asset('mainassets/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <!-- Début Topbar -->
    @include('inc.guest.topbar')
    <!-- Fin Topbar -->


    <!-- Début Navbar -->
    @include('inc.guest.navbar')
    <!-- Fin Navbar -->

    <!-- En-tête de la page -->
    <div class="container-fluid bg-secondary mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 300px">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">Détails du produit</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="/">Accueil</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">Détails du produit</p>
            </div>
        </div>
    </div>
    <!-- Fin de l'en-tête de la page -->

    <!-- Détails du produit -->
    <div class="container-fluid py-5">
        <div class="row px-xl-5">
            <!-- Carrousel d'images du produit -->
            <div class="col-lg-5 pb-5">
                <div id="product-carousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner border">
                        <div class="carousel-item active">
                            <img class="w-100 h-100" src="{{ asset('uploads') }}/{{ $product->photo }}"
                                alt="Image du produit">
                        </div>
                    </div>
                </div>
            </div>

            @php
                // Calculer la moyenne des avis
                $totalReviews = count($product->reviews);
                $averageRating = $totalReviews > 0 ? $product->reviews->avg('rate') : 0;
            @endphp

            <!-- Détails du produit -->
            <div class="col-lg-7 pb-5">
                <h3 class="font-weight-semi-bold">{{ $product->name }}</h3>
                <div class="d-flex align-items-center mb-3">
                    <!-- Affichage des étoiles -->
                    <div class="text-primary mr-2">
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= floor($averageRating))
                                <small class="fas fa-star"></small>
                            @elseif ($i === ceil($averageRating) && $averageRating - floor($averageRating) >= 0.5)
                                <small class="fas fa-star-half-alt"></small>
                            @else
                                <small class="far fa-star"></small>
                            @endif
                        @endfor
                    </div>
                    <!-- Nombre d'avis -->
                    <small class="pt-1 text-muted">({{ $totalReviews }} Avis)</small>
                </div>
                <h3 class="font-weight-semi-bold text-primary mb-4">{{ $product->price }} TND</h3>
                <p class="mb-4">{{ $product->description }}</p>
                <form action="/client/order/store" method="POST">
                    <div class="d-flex align-items-center mb-4 pt-2">
                        @csrf
                        <input type="hidden" value="{{ $product->id }}" name="idproduct">
                        <button type="submit" class="btn btn-primary px-3"><i class="fa fa-shopping-cart mr-1"></i>
                            Ajouter au panier</button>
                    </div>
                </form>
                <div class="d-flex pt-2">
                    <p class="text-dark font-weight-medium mb-0 mr-2">Partager sur :</p>
                    <div class="d-inline-flex">
                        <a class="text-primary px-2" href="#"><i class="fab fa-facebook-f"></i></a>
                        <a class="text-primary px-2" href="#"><i class="fab fa-twitter"></i></a>
                        <a class="text-primary px-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a class="text-primary px-2" href="#"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Onglets pour la description du produit et les avis -->
        <div class="row px-xl-5">
            <div class="col">
                <!-- Navigation des onglets -->
                <div class="nav nav-tabs justify-content-center border-secondary mb-4">
                    <a class="nav-item nav-link active" data-toggle="tab" href="#tab-pane-1">
                        <i class="fas fa-info-circle"></i> Description
                    </a>
                    <a class="nav-item nav-link" data-toggle="tab" href="#tab-pane-3">
                        <i class="fas fa-star"></i> Avis ({{ count($product->reviews) }})
                    </a>
                </div>

                <!-- Contenu des onglets -->
                <div class="tab-content bg-light p-4 rounded">
                    <!-- Description du produit -->
                    <div class="tab-pane fade show active" id="tab-pane-1">
                        <h4 class="mb-3">Description du produit</h4>
                        <p class="text-muted">{{ $product->description }}</p>
                    </div>

                    <!-- Section des avis -->
                    <div class="tab-pane fade" id="tab-pane-3">
                        <div class="row">
                            <!-- Avis existants -->
                            <div class="col-md-6">
                                <h4 class="mb-4 text-primary">{{ count($product->reviews) }} avis pour
                                    "{{ $product->name }}"</h4>
                                @foreach ($product->reviews as $review)
                                    <div class="media mb-4 p-3 border rounded bg-white shadow-sm">
                                        <img src="{{ asset('mainassets/img/user.jpg') }}" alt="Image de l'utilisateur"
                                            class="img-fluid mr-3 rounded-circle" style="width: 50px;">
                                        <div class="media-body">
                                            <h6 class="mb-1 font-weight-bold text-dark">{{ $review->user->name }}
                                                <small class="text-muted"> - {{ $review->created_at->format('M d, Y') }}</small>
                                            </h6>
                                            <div class="text-warning mb-2">
                                                @for ($i = 0; $i < $review->rate; $i++)
                                                    <i class="fas fa-star"></i>
                                                @endfor
                                                @for ($i = $review->rate; $i < 5; $i++)
                                                    <i class="far fa-star"></i>
                                                @endfor
                                            </div>
                                            <p class="mb-0" style="color: #555;">{{ $review->content }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Laisser un avis -->
                            <div class="col-md-6">
                                <h4 class="mb-4 text-primary">Laisser un avis</h4>
                                <small class="d-block text-muted mb-3">Votre adresse e-mail ne sera pas publiée.
                                    Les champs obligatoires sont marqués *</small>
                                <form action="/client/review/store" method="POST"
                                    class="p-3 border rounded bg-white shadow-sm">
                                    @csrf
                                    <input type="hidden" value="{{ $product->id }}" name="product_id">
                                    <div class="form-group">
                                        <label class="mb-1 font-weight-bold">Votre note *</label>
                                        <select class="form-control" name="rate" required>
                                            <option value="" disabled selected>Choisir une note</option>
                                            <option value="1">1 - Médiocre</option>
                                            <option value="2">2 - Passable</option>
                                            <option value="3">3 - Bon</option>
                                            <option value="4">4 - Très bon</option>
                                            <option value="5">5 - Excellent</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="message" class="mb-1 font-weight-bold">Votre avis *</label>
                                        <textarea id="message" cols="30" rows="5" class="form-control" name="content"
                                            placeholder="Écrivez votre avis ici..." required></textarea>
                                    </div>
                                    <div class="form-group mb-0 text-right">
                                        <button type="submit" class="btn btn-primary px-4 py-2">
                                            <i class="fas fa-paper-plane"></i> Soumettre un avis
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Fin des détails du produit -->


    <!-- Début Footer -->
    @include('inc.guest.footer')
    <!-- Fin Footer -->


    <!-- Bibliothèques JavaScript -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('mainassests/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('mainassests/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Fichier Javascript de Contact -->
    <script src="{{ asset('mainassests/mail/jqBootstrapValidation.min.js') }}"></script>
    <script src="{{ asset('mainassests/mail/contact.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('mainassests/js/main.js') }}"></script>
</body>

</html>
