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
       <h1 class=" font-bold mb-3 " > Rechercher un article </h1> 
       <form method="GET" action="{{route('articles.find')}}">
            <table class="table" >
                <tr>
                    <th>ID</th>
                    <td>
                        {{-- @isset($article) 
                            <input type="text" name="id" class="form-control " value="{{$article->id}}">
                        @else
                            @isset($id)
                                <input type="text" name="id" class="form-control" value="{{$id}}" > 
                            @else
                                <input type="text" name="id" class="form-control"  > 
                            @endisset
                        @endisset    --}}

                        
                        {{-- @error('id')
                            <span class="text-danger">{{$message}}</span>
                        @enderror --}}
                        @isset($id)
                            <input type="text" name="id" class="form-control"  value="{{$id}}"> 
                        @else  
                            <input type="text" name="id" class="form-control"  value="<?= isset($article) ? $article->id :'' ?>"> 
                        @endif
                    </td>
                </tr>
                <tr>
                    <td colspan="2" > 
                        <input type="submit" class=" me-2 btn btn-primary" value="Rechercher">

                        <input type="reset" class=" me-2 btn btn-danger" value="Rénitialiser">
                        <a class="btn text-white bg-dark-subtle" href="{{route('articles.index')}}">Annuler</a>
                    </td>
                </tr>
            </table>
       </form>
        @isset($article)
            <h1 class=" font-bold mb-3 " > Détails </h1>
                <table class="mb-3 table table-active  " >
                    <tr>
                        <th>Id</th>
                        <td>{{$article->id}}</td>
                    </tr>
                    <tr>
                        <th>Désignation</th>
                        <td>{{$article->designation}}</td>
                    </tr>
                    <tr>
                        <th>Prix</th>
                        <td>{{$article->prix}}</td>
                    </tr>
                    <tr>
                        <th>Quantité</th>
                        <td>{{$article->quantite}}</td>
                    </tr>
                </table>
            <a href="{{route("articles.index")}}"><Button class="btn btn-primary mt-4" >Retour à la list des articles</Button></a>
        @endisset
        @isset($message)
            <p class="alert alert-danger w-100 text-center" >
                {{$message}} 
            </p>
        @endisset

    </div>
</body>
</html>