<!doctype html>
<html lang="fr" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Listes Commandes</title>
    <link rel="apple-touch-icon" sizes="180x180" href="assets/img/favicons/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/img/favicons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/img/favicons/favicon-16x16.png">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicons/favicon.ico">
    <link rel="manifest" href="assets/img/favicons/manifest.json">
    <meta name="msapplication-TileImage" content="assets/img/favicons/mstile-150x150.png">
    <meta name="theme-color" content="#ffffff">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&amp;display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&amp;display=swap"
        rel="stylesheet">
    <link href="{{ asset('dashassets/css/phoenix.min.css') }}" rel="stylesheet" id="style-default">
    <link href="{{ asset('dashassets/css/user.min.css') }}" rel="stylesheet" id="user-style-default">
</head>

<body>
    <main class="main" id="top">
        <div class="container-fluid px-0">
            @include('inc.admin.sidebar')
            @include('inc.admin.nav')

            <div class="content py-5">
                <div class="row">
                    <div class="col-12">
                        <h1 class="mb-4">Liste des Commandes</h1>
                        <hr />
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th class="text-center align-middle" scope="col" style="width:5%;">#</th>
                                        <th class="text-end align-middle" scope="col" style="width:6%;">Total</th>
                                        <th class="text-start align-middle" scope="col" style="width:28%;">Client</th>
                                        <th class="text-center align-middle" scope="col" style="width:10%;">État</th>
                                        <th class="text-end align-middle" scope="col" style="width:15%;">Date</th>
                                        <th class="text-center align-middle" scope="col" style="width:10%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($commande as $index => $commande)
                                    <tr>
                                        <td class="text-center align-middle">
                                            <a class="fw-semi-bold" href="#!">Commande n°{{ $index + 1 }}</a>
                                        </td>
                                        <td class="text-center align-middle fw-semi-bold">{{ $commande->getTotal() }}</td>
                                        <td class="text-center align-middle">{{ $commande->nom }} {{ $commande->prenom }}</td>
                                        <td class="text-center align-middle text-700 fw-bold">{{ $commande->etat }}</td>
                                        <td class="text-center align-middle">{{ $commande->created_at }}</td>
                                        <td class="text-center align-middle">
                                            <div class="d-flex justify-content-center">
                                                <button class="btn btn-link me-2" type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#details{{ $index }}" aria-expanded="false"
                                                    aria-controls="details{{ $index }}"
                                                    onclick="toggleIcon(this, {{ $index }})">
                                                    <i class="bi bi-chevron-down" id="icon{{ $index }}"></i>
                                                </button>
                                                
                                                @if($commande->etat != 'validée')
                                                    <form action="{{ route('admin.commandes.valider', $commande->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit" class="btn btn-success btn-sm" 
                                                            onclick="return confirm('Êtes-vous sûr de vouloir valider cette commande ?')">
                                                            <i class="bi bi-check-lg"></i> Valider
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    <!-- Détails de la commande avec produits -->
                                    <tr id="details{{ $index }}" class="collapse">
                                        <td colspan="6">
                                            <div class="card p-3">
                                                <h5>Détails de la Commande</h5>
                                                <hr>
                                                <p><strong>Client :</strong> {{ $commande->nom }} {{ $commande->prenom }}</p>
                                                <p><strong>Email :</strong> {{ $commande->email }}</p>
                                                <p><strong>Numéro de téléphone :</strong> {{ $commande->num_tel }}</p>
                                                <p><strong>Adresse :</strong> {{ $commande->adresse }}</p>
                                                <p><strong>Total :</strong> {{ $commande->getTotal() }} TND</p>
                                                <p><strong>Date :</strong> {{ $commande->created_at }}</p>
                                                <hr>
                                                <h6>Produits commandés :</h6>
                                                <ul>
                                                    @foreach ($commande->ligneCommandes as $ligne)
                                                        <li>{{ $ligne->product->name }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="{{ asset('dashassets/js/phoenix.js') }}"></script>
    <script src="{{ asset('dashassets/js/ecommerce-dashboard.js') }}"></script>
    <link src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <script>
        function toggleIcon(button, index) {
            var icon = document.getElementById('icon' + index);
            var collapseElement = document.getElementById('details' + index);

            // Utilisation de la méthode Bootstrap pour activer/désactiver le collapse
            var collapse = new bootstrap.Collapse(collapseElement, {
                toggle: true
            });

            // Changer l'icône de la flèche
            if (collapseElement.classList.contains('show')) {
                icon.classList.remove('bi-chevron-down');
                icon.classList.add('bi-chevron-up');
            } else {
                icon.classList.remove('bi-chevron-up');
                icon.classList.add('bi-chevron-down');
            }
        }
    </script>

</body>
</html>
