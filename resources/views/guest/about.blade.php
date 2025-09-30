<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>À Propos</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Friperie en ligne" name="keywords">
    <meta content="Friperie en ligne, Mode durable, Vêtements vintage" name="description">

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
    <!-- Topbar Start -->
    @include('inc.guest.topbar')
    <!-- Topbar End -->

    <!-- Navbar Start -->
    @include('inc.guest.navbar')
    <!-- Navbar End -->

    <!-- En-tête de page Début -->
    <div class="container-fluid bg-secondary mb-5">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 300px">
            <h1 class="font-weight-semi-bold text-uppercase mb-3">À Propos de Notre Friperie</h1>
            <div class="d-inline-flex">
                <p class="m-0"><a href="/">Accueil</a></p>
                <p class="m-0 px-2">-</p>
                <p class="m-0">À Propos</p>
            </div>
        </div>
    </div>
    <!-- En-tête de page Fin -->

    <!-- À Propos Début -->
    <div class="container-fluid pt-5">
        <div class="text-center mb-4">
            <h2 class="section-title px-5"><span class="px-2">Bienvenue dans notre friperie en ligne</span></h2>
        </div>
        <div class="row px-xl-5">
            <div class="col-lg-7 mb-5">
                <h5 class="font-weight-semi-bold mb-3">Qui sommes-nous ?</h5>
                <p>Nous sommes une friperie en ligne passionnée par la mode durable. Nous croyons fermement que la mode
                    peut être à la fois tendance et respectueuse de l'environnement. Notre boutique propose une large
                    sélection de vêtements vintage, de seconde main et de pièces uniques, soigneusement choisies pour
                    leur qualité et leur style intemporel.</p>
                <p>Nous offrons à nos clients la possibilité de redécouvrir la mode tout en réduisant leur empreinte
                    carbone. En achetant chez nous, vous donnez une seconde vie à des vêtements tout en adoptant un
                    style unique qui raconte une histoire.</p>

                <h5 class="font-weight-semi-bold mb-3">Notre Mission</h5>
                <p>Notre mission est de rendre la mode vintage accessible à tous, tout en promouvant la durabilité. Nous
                    nous engageons à offrir une expérience d'achat en ligne simple, agréable et éthique. Grâce à notre
                    sélection rigoureuse, nous garantissons des produits de qualité à des prix abordables.</p>
            </div>
            <div class="col-lg-5 mb-5">
                <h5 class="font-weight-semi-bold mb-3">Notre Engagement</h5>
                <p>Nous nous engageons à réduire l'impact environnemental de l'industrie de la mode en offrant une
                    alternative responsable à la consommation de masse. Chaque achat chez nous soutient non seulement un
                    modèle de consommation durable, mais aussi des pratiques éthiques dans le secteur de la mode.</p>
                <p>De plus, nous sélectionnons des vêtements dans un excellent état et nous les mettons en valeur à
                    travers des descriptions détaillées et des photos haute qualité pour que vous puissiez choisir en
                    toute confiance.</p>

                <h5 class="font-weight-semi-bold mb-3">Notre Histoire</h5>
                <p>
                    Notre aventure a commencé il y a 1 an, lorsque j'ai vu la surpopulation des marchés des friperies.
                    Fascinés par l'unicité et la qualité des vêtements d'époque, nous avons eu envie de partager cette
                    passion avec le plus grand nombre.
                    C'est ainsi qu'est née notre Friperie en ligne.
                </p>
            </div>
        </div>
    </div>
    <!-- À Propos Fin -->

    <!-- Footer Start -->
    @include('inc.guest.footer')
    <!-- Footer End -->

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('mainassests/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('mainassests/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('mainassests/js/main.js') }}"></script>
</body>

</html>
