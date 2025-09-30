<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Finaliser Commande</title>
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

    <!-- Bibliothèque Stylesheet -->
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

    <!-- Début de l'en-tête de page -->
    <div class="container-fluid bg-secondary mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 300px">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">Finaliser la commande</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="/">Accueil</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">Finaliser Commande</p>
            </div>
        </div>
    </div>
    <!-- Fin de l'en-tête de page -->


    <!-- Début Checkout -->
    <div class="container-fluid pt-5">
        <div class="row px-xl-5">
            <!-- Adresse de facturation -->
            <div class="col-lg-8">
                <form method="POST" action="/client/chekout">
                    @csrf
                    <input type="hidden" name="commande" value="{{ $commande->id }}">
                    <div class="mb-4">
                        <h4 class="font-weight-semi-bold mb-4">Adresse de facturation</h4>
                        <div class="row">
                            <!-- Prénom -->
                            <div class="col-md-6 form-group">
                                <label for="first-name">Prénom</label>
                                <input name="prenom" class="form-control" id="first-name" type="text"
                                    placeholder="Jean" required>
                            </div>
                            <!-- Nom -->
                            <div class="col-md-6 form-group">
                                <label for="last-name">Nom</label>
                                <input name="nom" class="form-control" id="last-name" type="text"
                                    placeholder="Dupont" required>
                            </div>
                            <!-- E-mail -->
                            <div class="col-md-6 form-group">
                                <label for="email">E-mail</label>
                                <input name="email" class="form-control" id="email" type="email"
                                    placeholder="exemple@email.com" required>
                            </div>
                            <!-- Numéro de téléphone -->
                            <div class="col-md-6 form-group">
                                <label for="mobile">Numéro de téléphone</label>
                                <input name="num_tel" class="form-control" id="mobile" type="text"
                                    placeholder="+216 123 456 789" required>
                            </div>
                            <!-- Adresse -->
                            <div class="col-md-12 form-group">
                                <label for="address-1">Adresse</label>
                                <input name="adresse" class="form-control" id="address-1" type="text"
                                    placeholder="123 Rue" required>
                            </div>
                        </div>
                    </div>
            </div>

            <!-- Résumé de la commande -->
            <div class="col-lg-4">
                <div class="card border-secondary mb-5">
                    <div class="card-header bg-secondary text-white">
                        <h4 class="font-weight-semi-bold m-0">Résumé de la commande</h4>
                    </div>
                    <div class="card-body">
                        <h5 class="font-weight-medium mb-3">Produits</h5>
                        @foreach ($commande->lignecommandes as $lc)
                            <div class="d-flex justify-content-between">
                                <p>{{ $lc->product->name }}</p>
                                <p>{{ number_format($lc->product->price, 2) }} TND</p>
                            </div>
                        @endforeach
                        <hr class="mt-0">
                        <div class="d-flex justify-content-between mb-3">
                            <h6 class="font-weight-medium">Sous-total</h6>
                            <h6 class="font-weight-medium">{{ number_format($commande->getTotal(), 2) }} TND</h6>
                        </div>
                        <div class="d-flex justify-content-between">
                            <h6 class="font-weight-medium">Livraison</h6>
                            <h6 class="font-weight-medium">10.00 TND</h6>
                        </div>
                        <hr class="mt-0">
                        <div class="d-flex justify-content-center">
                            <h6 class="font-weight-medium">Payment a la livraison</h6>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-secondary">
                        <div class="d-flex justify-content-between">
                            <h5 class="font-weight-bold">Total</h5>
                            <h5 class="font-weight-bold">{{ number_format($commande->getTotal() + 10, 2) }} TND</h5>
                        </div>
                        <button type="submit" class="btn btn-primary btn-block my-3 py-3">Confirmer Commande</button>
                    </div>
                </div>
            </div>
        </div>
        </form>
    </div>
    <!-- Fin Checkout -->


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
