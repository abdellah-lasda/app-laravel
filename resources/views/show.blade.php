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
        <h1 class=" font-bold mb-3 " > Détails </h1>
            @if ($article)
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
            @else
                <p class="alert alert-danger w-100 text-center" >
                    Article Introvable  
                </p>
            @endif
        <a href="{{route("articles.index")}}" class="btn btn-primary" >Retour à la list des articles</a>
    </div>
</body>
</html>