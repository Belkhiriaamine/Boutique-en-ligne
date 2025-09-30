<nav class="navbar navbar-light navbar-top navbar-expand">
    <div class="navbar-logo">
        <button class="btn navbar-toggler navbar-toggler-humburger-icon" type="button"
            data-bs-toggle="collapse" data-bs-target="#navbarVerticalCollapse" aria-controls="navbarVerticalCollapse"
            aria-expanded="false" aria-label="Toggle Navigation">
            <span class="navbar-toggle-icon"><span class="toggle-line"></span></span>
        </button>
        <a class="navbar-brand me-1 me-sm-3" href="index.html">
            <div class="d-flex align-items-center">
                <div class="d-flex align-items-center">
                    <a href="/admin/dashboard">
                        <img src="{{ asset('dashassets/img/icons/logo.png') }}" alt="phoenix" width="32">
                    </a>
                    <a href="/admin/dashboard">
                        <p class="logo-text ms-2 d-none d-sm-block">Friperie</p>
                    </a>
                </div>
            </div>
        </a>
    </div>
    <div class="collapse navbar-collapse">
        <div class="search-box d-none d-lg-block" style="width:25rem;">
            <form class="position-relative" data-bs-toggle="search" data-bs-display="static">
                <input class="form-control form-control-sm search-input search min-h-auto" type="search"
                    placeholder="Rechercher..." aria-label="Search">
                <span class="fas fa-search search-box-icon"></span>
            </form>
        </div>
        <ul class="navbar-nav navbar-nav-icons ms-auto flex-row">
            <li class="nav-item dropdown">
                <a class="nav-link" id="navbarDropdownNotification" href="#" role="button" data-bs-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    <span class="text-700" data-feather="bell" style="height:20px;width:20px;"></span>
                </a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link notification-indicator notification-indicator-primary" id="navbarDropdownSettings"
                    href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="text-700" data-feather="settings" style="height:20px;width:20px;"></span>
                </a>
            </li>
            
            <li class="nav-item dropdown">
                <a class="nav-link lh-1 px-0 ms-5" id="navbarDropdownUser" href="#" role="button"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div class="avatar avatar-l"><img class="rounded-circle" src="{{ asset('mainassets/img/admin.jpg') }}"
                            alt=""></div>
                </a>
                <div class="dropdown-menu dropdown-menu-end py-0 dropdown-profile shadow border border-300"
                    aria-labelledby="navbarDropdownUser">
                    <div class="card bg-white position-relative border-0">
                        <div class="card-body p-0 overflow-auto scrollbar" style="height: 18rem;">
                            <div class="text-center pt-4 pb-3">
                                <div class="avatar avatar-xl"><img class="rounded-circle"
                                        src="{{ asset('mainassets/img/admin.jpg') }}" alt=""></div>
                                <h6 class="mt-2">{{ Auth::user()->name }}</h6>
                            </div>
                            <ul class="nav d-flex flex-column mb-2 pb-1">
                                <li class="nav-item"><a class="nav-link px-3" href="/admin/profile"><span
                                            class="me-2 text-900" data-feather="user"></span>Profil</a>
                                </li>
                                <li class="nav-item"><a class="nav-link px-3" href="#!"><span
                                            class="me-2 text-900" data-feather="help-circle"></span>Centre d'Aide</a></li>
                                <li class="nav-item"><a class="nav-link px-3" href="#!"><span
                                            class="me-2 text-900" data-feather="globe"></span>Langue</a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-footer p-0 border-top">
                            <hr>
                            <div class="px-3">
                                <a onclick="event.preventDefault();
                                         document.getElementById('logout-form').submit();"
                                    class="btn btn-phoenix-secondary d-flex flex-center w-100" href="#!"><span
                                        class="me-2" data-feather="log-out"></span>Se Déconnecter</a>

                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </div>
                            <div class="my-2 text-center fw-bold fs--2 text-600"><a class="text-600 me-1"
                                    href="#!">Politique de confidentialité</a>&bull;<a class="text-600 mx-1"
                                    href="#!">Conditions</a>&bull;<a class="text-600 ms-1" href="#!">Cookies</a>
                            </div>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
    </div>
</nav>
