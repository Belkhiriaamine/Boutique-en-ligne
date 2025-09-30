<div class="container-fluid">
    <div class="row border-top px-xl-5">
        <div class="col-lg-3 d-none d-lg-block">
            <a class="btn shadow-none d-flex align-items-center justify-content-between bg-primary text-white w-100"
                data-toggle="collapse" href="#navbar-vertical"
                style="height: 65px; margin-top: 15px; padding: 0 30px; border-radius: 5px;">
                <h6 class="m-0">Catégories</h6>
                <i class="fa fa-angle-down text-dark"></i>
            </a>
            <nav class="collapse position-absolute navbar navbar-vertical navbar-light align-items-start p-0 border border-top-0 border-bottom-0 bg-light"
                id="navbar-vertical" style="width: calc(100% - 30px); z-index: 1;">
                <div class="navbar-nav w-100 overflow-hidden" style="height: 410px">
                    @foreach ($categories as $c)
                        <a href="/products/{{ $c->id }}/list" class="nav-item nav-link">{{ $c->name }}</a>
                    @endforeach
                </div>
            </nav>
        </div>
        <div class="col-lg-9 mx-auto">
            <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 px-4">
                <a href="#" class="text-decoration-none d-block d-lg-none">
                    <h1 class="m-0 display-5 font-weight-semi-bold">
                        <span class="text-primary font-weight-bold border px-3 mr-1">F</span>riperie
                    </h1>
                </a>
                <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                    <div class="navbar-nav mr-auto py-0">
                        <a href="/" class="nav-item nav-link">Accueil</a>
                        <a href="/shop" class="nav-item nav-link">Nos Produits</a>
                        <a href="/client/cart" class="nav-item nav-link">Panier</a>
                        <a href="/about" class="nav-item nav-link">À Propos</a>
                    </div>
                    <div class="navbar-nav ml-auto py-0">
                        <!-- Vérification de l'authentification -->
                        @auth
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu">
                                    <a href="/client/profile" class="dropdown-item">Profil</a>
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
                        @else
                            <a href="/login" class="nav-item nav-link">Se Connecter</a>
                            <a href="/register" class="nav-item nav-link">S'inscrire</a>
                        @endauth
                    </div>
                </div>
        </div>
        </nav>
    </div>
</div>
</div>
