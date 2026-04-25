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
    <div class=" w-100 h-100" >
        <header class=" bg-primary text-white p-3 " >
            Liste des employes
        </header>
        <main class="px-3 py-3" >
            <table class="table table-striped" >
                <thead>
                    <tr>
                        <th class="bg-dark text-white ">ID</th>
                        <th class="bg-dark text-white ">Matricule</th>
                        <th class="bg-dark text-white ">Nom</th>
                        <th class="bg-dark text-white ">Prenom</th>
                        <th class="bg-dark text-white ">Email</th>
                        <th class="bg-dark text-white ">Date d'embauche</th>
                        <th class="bg-dark text-white ">Salaire</th>
                        <th class="bg-dark text-white ">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employes as $emp )
                        <tr>
                            <td>{{$emp->id}}</td>
                            <td>{{$emp->matricule}}</td>
                            <td>{{$emp->nom}}</td>
                            <td>{{$emp->prenom}}</td>
                            <td>{{$emp->email}}</td>
                            <td>{{$emp->date_embauche}}</td>
                            <td>{{$emp->salaire}} DH</td>
                            <td>
                                <a href="{{route('show',$emp->id)}}"><button class="btn btn-primary" >Voir</button></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </main>

    </div>
</body>
</html>