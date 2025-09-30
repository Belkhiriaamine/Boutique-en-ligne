<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Panier</title>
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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


    <!-- Libraries Stylesheet -->
    <link href="{{ asset('mainassets/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('mainassets/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <!-- Topbar Start -->
    @include('inc.guest.topbar')
    <!-- Topbar End -->


    <!-- Navbar Start -->
    @include('inc.guest.navbar')
    <!-- Navbar End -->

    <!-- Page Header Start -->
    <div class="container-fluid bg-secondary mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 300px">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">Panier</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="/">Accueil</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">Panier</p>
            </div>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Cart Start -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mx-auto my-4 p-3"
            role="alert" style="max-width: 600px; border-radius: 8px;">
            <span class="fas fa-check-circle text-success fs-4 me-3"></span>
            <p class="mb-0 flex-grow-1" style="line-height: 1.5;">{{ session('success') }}</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center mx-auto my-4 p-3"
            role="alert" style="max-width: 600px; border-radius: 8px;">
            <span class="fas fa-info-circle text-warning fs-4 me-3"></span>
            <p class="mb-0 flex-grow-1" style="line-height: 1.5;">{{ session('error') }}</p>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif



    <div class="container-fluid pt-5">
        <div class="row px-xl-5">
            <!-- Cart Table -->
            <div class="col-lg-8 mb-5">
                @if($commande->lignecommandes->isEmpty())
                <div class="alert alert-info text-center ms-auto" role="alert" style="max-width: 600px;">
                    Votre panier est vide.
                </div>
                @else
                    <table class="table table-bordered text-center">
                        <thead class="bg-secondary text-white">
                            <tr>
                                <th>Produit</th>
                                <th>Prix</th>
                                <th>Supprimer</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($commande->lignecommandes as $lc)
                                <tr>
                                    <td class="align-middle d-flex align-items-center">
                                        <img src="{{ asset('uploads/' . $lc->product->photo) }}" alt="{{ $lc->product->name }}" class="img-thumbnail" style="width: 60px; height: 60px; margin-right: 10px;">
                                        <span>{{ $lc->product->name }}</span>
                                    </td>
                                    <td class="align-middle">{{ number_format($lc->product->price, 2) }} TND</td>
                                    <td class="align-middle">
                                        <a href="/client/lc/{{ $lc->id }}/destroy" class="btn btn-sm btn-danger">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
    
            <!-- Cart Summary -->
            @if($commande->lignecommandes->isNotEmpty())
                <div class="col-lg-4">
                    <form action="/client/chekoutpage" method="POST">
                        @csrf
                        <input type="hidden" name="commande" value="{{ $commande->id }}">
                    <!-- Summary Card -->
                    <div class="card border-secondary">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="font-weight-bold m-0">Résumé du panier</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <span>Sous-total</span>
                                <span>{{ number_format($commande->getTotal() ,2)}} TND</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span>Livraison</span>
                                <span>10.00 TND</span>
                            </div>
                        </div>
                        <div class="card-footer bg-light">
                            <div class="d-flex justify-content-between mb-3">
                                <h5 class="font-weight-bold">Total</h5>
                                <h5 class="font-weight-bold">{{ number_format($commande->getTotal() +10 ,2)}} TND</h5>
                            </div>
                            <button type="submit" class="btn btn-block btn-primary py-3" >Commander</button>
                        </div>
                    </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
    
    <!-- Cart End -->


    <!-- Footer Start -->
    @include('inc.guest.footer')
    <!-- Footer End -->


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('mainassests/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('mainassests/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Contact Javascript File -->
    <script src="{{ asset('mainassests/mail/jqBootstrapValidation.min.js') }}"></script>
    <script src="{{ asset('mainassests/mail/contact.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('mainassests/js/main.js') }}"></script>
</body>

</html>
