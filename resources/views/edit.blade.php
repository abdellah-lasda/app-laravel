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
    <div class=" p-2 " >
        <h1 class=" font-bold mb-3 " > Modifier l'article </h1>
        @isset($article)
            @if ($article)
                <form action="{{route("articles.update",$article->id)}}" method="POST" >
                    @csrf
                    @method("PUT")
                    @if ($errors->any())
                        <ul class="alert alert-danger px-5 " >
                            @foreach ($errors->all() as $e )
                                <li> {{$e}} </li>
                            @endforeach
                        </ul>
                    @endif
                    <table class="mb-3 table">
                        <tr>
                            <th>Désignation</th>
                            <td> 
                                <input type="text" name="designation" value="{{$article->designation}}" class="form-control @error("designation") is-invalid @enderror"> 
                                @error("designation")
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </td>

                        </tr>
                        <tr>
                            <th>Prix</th>
                            <td> 
                                <input type="text" name="prix" value="{{$article->prix}}" class="form-control @error("prix") is-invalid @enderror"> 
                                 @error("prix")
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </td>
                        </tr>
                        <tr>
                            <th>Quantité</th>
                            <td> 
                                <input type="text" name="quantite" value="{{$article->quantite}}" class="form-control @error("quantite") is-invalid @enderror "> 
                                @error("quantite")
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2" > 
                                <input type="submit" class="btn btn-primary" value="Enregistrer les modifications">
                                <input type="reset" class="btn btn-danger" value="Annuler les modifications">
                                <a class="btn text-white bg-dark-subtle" href="{{route('articles.index')}}">Annuler</a>
                            
                            </td>
                        </tr>
                    </table>
                </form>
            @else
                <p class="alert alert-danger w-100 text-center" >
                    Article Introvable  
                </p>
            @endif
        @else
            <p class="alert alert-danger w-100 text-center" >
                Problem dans la récupiration des donnée de l'article  
            </p>
        @endisset  
    </div>
</body>
</html>