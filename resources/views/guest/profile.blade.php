<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Profile</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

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

    <!-- Content Start -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                @include('inc.flash-message')
                <h2 class="mt-3 text-center">Client Modifier le Profil</h2>
                <hr>
                <form action="/client/profile/update" method="POST" class="p-4 border rounded shadow-sm bg-light">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="name">Nom d'utilisateur :</label>
                        <input type="text" id="name" value="{{ auth()->user()->name }}" class="form-control" name="name">
                    </div>

                    <div class="form-group mb-3">
                        <label for="email">Email :</label>
                        <input type="email" id="email" value="{{ auth()->user()->email }}" class="form-control" name="email">
                    </div>

                    <div class="form-group mb-4">
                        <label for="password">Mot de passe :</label>
                        <input type="password" id="password" class="form-control" name="password" placeholder="Entrer nouveau mot de passe">
                    </div>

                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-primary px-4">Sauvegarder</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Content End -->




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
