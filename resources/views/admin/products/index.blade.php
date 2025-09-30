<!doctype html>
<html lang="en-US" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Phoenix</title>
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
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;1,100;1,200;1,300;1,400;1,500;1,600;1,700&amp;display=swap"
        rel="stylesheet">
    <link href="{{ asset('dashassets/css/phoenix.min.css') }}" rel="stylesheet" id="style-default">
    <link href="{{ asset('dashassets/css/user.min.css') }}" rel="stylesheet" id="user-style-default">
    <style>
        body {
            opacity: 0;
        }
    </style>
</head>

<body>
    <main class="main" id="top">
        <div class="container-fluid px-0">

            @include('inc.admin.sidebar')
            @include('inc.admin.nav');

            <div class="content">
                <div class="pb-5">
                    <div class="row g-5">
                        <div>
                            <h1>Liste des Produits :</h1>
                            <hr />
                            <a data-bs-toggle="modal" data-bs-target="#exampleModal" class="btn btn-primary mt-3">Ajouter Produit</a>
                            <div class="mt-3">
                                <table class="table table-bordered text-center">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Nom</th>
                                            <th scope="col">Sexe</th>
                                            <th scope="col">Description</th>
                                            <th scope="col">Prix</th>
                                            <th scope="col">Image</th>
                                            <th scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($products as $index => $p)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $p->name }}</td>
                                                <td>{{ $p->sexe }}</td>
                                                <td>{{ $p->description }}</td>
                                                <td>{{ $p->price }}</td>
                                                <td>
                                                    <img src="{{ asset('uploads') }}/{{ $p->photo }}" width="100" alt="">
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-center gap-2">
                                                        <!-- Bouton Modifier avec Feather Icon -->
                                                        <a data-bs-toggle="modal"
                                                           data-bs-target="#editProduct{{ $p->id }}"
                                                           class="btn btn-success btn-sm">
                                                           <i data-feather="edit"></i> Modifier
                                                        </a>
                                                        
                                                        <!-- Bouton Supprimer avec Feather Icon -->
                                                        <a onclick="return confirm('Voulez-vous supprimer ce produit ?')"
                                                           href="/admin/product/{{ $p->id }}/delete"
                                                           class="btn btn-danger btn-sm">
                                                           <i data-feather="trash"></i> Supprimer
                                                        </a>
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
            
        </div>
    </main>



    <!--modal ajout -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ajouter Produit</h5><button class="btn p-1"
                        type="button" data-bs-dismiss="modal" aria-label="Close"><span
                            class="fas fa-times fs--1"></span></button>
                </div>
                <form action="/admin/product/store" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="exampleFormControlInput1">Categorie Produit </label>
                            <select name="categorie" class="form-control">
                                <option value="">-- Sélectionnez une Categorie --</option>
                                @foreach ($categories as $c)
                                <option value="{{ $c->id }}">{{$c->name}}</option>
                                @endforeach
                            </select>

                            @error('name')
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="exampleFormControlInput1">Nom </label>
                            <input name="name" class="form-control" id="exampleFormControlInput1" type="text"
                                placeholder="Taper nom Produit">

                            @error('name')
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="exampleFormControlInput1">Sexe</label>
                            <select name="sexe" class="form-control" id="sexe" id="exampleFormControlInput1"
                                type="text">
                                <option value="">-- Sélectionnez le Sexe --</option>
                                <option value="Homme">Homme</option>
                                <option value="Femme">Femme</option>
                                <option value="Enfant">Enfant</option>
                                <option value="Non spécifié">Non spécifié</option>
                            </select>

                            @error('sexe')
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-0">
                            <label class="form-label" for="exampleTextarea">Description </label>
                            <textarea name="description" class="form-control" rows="3"></textarea>

                            @error('description')
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="exampleFormControlInput1">Prix </label>
                            <input name="price" class="form-control" id="exampleFormControlInput1" type="number">

                            @error('price')
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="exampleFormControlInput1">Image </label>
                            <input name="photo" class="form-control" id="exampleFormControlInput1" type="file">

                            @error('photo')
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary" type="submit">Ajouter</button>
                        <button class="btn btn-outline-primary" type="button"
                            data-bs-dismiss="modal">Annuler</button>
                    </div>
            </div>
            </form>
        </div>
    </div>

    <!--modal modifier -->
    @foreach ($products as $index => $p)
        <div class="modal fade" id="editProduct{{ $p->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Modifier Produit</h5><button class="btn p-1"
                            type="button" data-bs-dismiss="modal" aria-label="Close"><span
                                class="fas fa-times fs--1"></span></button>
                    </div>
                    <form action="/admin/product/update" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" name="idproduit" value="{{ $p->id }}">
                            <img src="{{ asset('uploads') }}/{{ $p->photo }}" width="100"  alt="">

                            <div class="mb-3">
                                <label class="form-label" for="exampleFormControlInput1">Categorie Produit </label>
                                <select name="categorie" class="form-control">
                                    <option value="">-- Sélectionnez une Categorie --</option>
                                    @foreach ($categories as $c)
                                        <option value="{{ $c->id }}" {{ $p->category_id == $c->id ? 'selected' : '' }}>
                                            {{ $c->name }}
                                        </option>
                                    @endforeach
                                </select>
    
                                @error('categorie')
                                    <div class="alert alert-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
    
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="exampleFormControlInput1">Nom </label>
                                <input name="name" value="{{$p->name}}" class="form-control" id="exampleFormControlInput1"
                                    type="text" placeholder="Taper nom Produit">

                                @error('name')
                                    <div class="alert alert-danger">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="exampleFormControlInput1">Sexe</label>
                                <select name="sexe" class="form-control" id="sexe"
                                    id="exampleFormControlInput1" type="text">
                                    <option value="">-- Sélectionnez --</option>
                                    <option value="Homme" {{ $p->sexe == 'Homme' ? 'selected' : '' }}>Homme</option>
                                    <option value="Femme" {{ $p->sexe == 'Femme' ? 'selected' : '' }}>Femme</option>
                                    <option value="Enfant" {{ $p->sexe == 'Enfant' ? 'selected' : '' }}>Enfant</option>
                                    <option value="Non spécifié" {{ $p->sexe == 'Non spécifié' ? 'selected' : '' }}>Non spécifié</option>
                                </select>

                                @error('sexe')
                                    <div class="alert alert-danger">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-0">
                                <label class="form-label" for="exampleTextarea">Description </label>
                                <textarea name="description" class="form-control" rows="3">{{$p->description}}</textarea>

                                @error('description')
                                    <div class="alert alert-danger">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="exampleFormControlInput1">Prix </label>
                                <input name="price" value="{{$p->price}}" class="form-control" id="exampleFormControlInput1"
                                    type="number">

                                @error('price')
                                    <div class="alert alert-danger">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="exampleFormControlInput1">Image </label>
                                <input name="photo" class="form-control" id="exampleFormControlInput1"
                                    type="file">

                                @error('photo')
                                    <div class="alert alert-danger">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary" type="submit">Modifier</button>
                            <button class="btn btn-outline-primary" type="button"
                                data-bs-dismiss="modal">Annuler</button>
                        </div>
                </div>
                </form>
            </div>
        </div>
    @endforeach




    <script src="{{ asset('dashassets/js/phoenix.js') }}"></script>
    <script src="{{ asset('dashassets/js/ecommerce-dashboard.j') }}"></script>
</body>

</html>
