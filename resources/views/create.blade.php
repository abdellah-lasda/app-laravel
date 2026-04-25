<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="p-2" >
        <h1 class=" font-bold mb-3 " > Créer un nouvel article </h1>
        
        <form action="{{route("articles.store")}}" method="post"  >
            @csrf
            @if ($errors->any())
                <ul class="alert alert-danger px-5 " >
                    @foreach ($errors->all() as $e )
                        <li> {{$e}} </li>
                    @endforeach
                </ul>
            @endif
            <table class="mb-3 table table-light  " >
                <tr>
                    <th>Designation</th>
                    <td>
                        <input name="designation" class="form-control @error("designation") is-invalid @enderror " type="text" value="{{ old("designation") }}">
                        @error("designation")
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </td>
                </tr>
                <tr>
                    <th>Prix</th>
                    <td>
                        <input name="prix" class="form-control @error("prix") is-invalid @enderror " type="number" min="0" max="10000"  value="{{ old("prix") }}">
                        @error("prix")
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        </td>
                </tr>
                <tr>
                    <th>Quantité</th>
                    <td>
                        <input name="quantite" class="form-control @error("quantite") is-invalid @enderror " type="number" min="0" max="10000" value="{{ old("quantite") }}" >
                        @error("quantite")
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </td>
                </tr>
                <tr>
                    <td class="" colspan="2" >
                        <button type="submit" class="btn btn-primary ">Créer un article</button>
                        <button type="reset" class="btn btn-danger ">Rénitialiser</button>
                        <a class="btn text-white bg-dark-subtle" href="{{route("articles.index")}}">Annuler</a>
                    </td>
                </tr>
            </table>
        </form>

    </div>
</body>
</html>