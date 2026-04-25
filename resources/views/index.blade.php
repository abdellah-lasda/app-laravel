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
    <div class="p-3 w-100 h-100">
        <h1 class="mb-2" >Liste des Articles</h1>
        
        {{-- @if (session()->has('added'))
            <div class=" alert alert-success " >
                {{session()->get('added')}}
            </div>
        @elseif (session()->has('deleted') )
            <div class=" alert alert-success " >
                {{session()->get('deleted')}}
            </div>
        @elseif (session('message') )
            <div class=" alert alert-success " >
                {{session('message')}}
            </div>
        @elseif (session(('updated') ))
            <div class=" alert alert-success " >
                {{session()->get('updated')}}
            </div>
        @endif --}}

        @if (session('message'))
            <div class=" alert alert-success " >
                {{session()->get('message')}}
            </div>
        @endif


        <div>
            <a href="{{route("articles.create")}}" class=" btn btn-primary mb-2 " >Créer un article</a>
            <a href="{{route("articles.searchForm")}}"><button class=" btn btn-primary mb-2 " >Rechercher un article</button></a>
        </div>
        
        <table class="table table-striped" >
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Designation</th>
                    <th>Prix</th>
                    <th>Quantite</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @isset($articles)
                    @forelse ( $articles as $art )
                        <tr>
                            <td>{{$art->id}}</td>
                            <td>{{$art->designation}}</td>
                            <td>{{$art->prix}}</td>
                            <td>{{$art->quantite}}</td>
                            <td class="d-flex gap-3" >
                                <a href="{{route('articles.show',$art->id)}}" class=" btn bg-primary-subtle" >Afficher</a>
                                <a href="{{route('articles.edit',$art->id)}}" class=" btn btn-warning" >Modifier</a>
                                {{-- <a href="{{route('articles.destroy',$art->id)}}" class=" btn bg-danger-subtle" >Supprimer</a> --}}
                                <form class="d-inline" method="post"  action="{{route('articles.destroy',$art->id)}}">
                                    @csrf
                                    @method("DELETE")
                                    <button type="submit" class="btn btn-danger " onclick="return confirm('vous les vous vraiment supprimer se article ?')"  >Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class=" text-center text-danger "  >
                                list des articles est vide
                            </td>
                        </tr>
                    @endforelse 
                @endisset

            </tbody>
        </table>
        
    </div>
</body>
</html>