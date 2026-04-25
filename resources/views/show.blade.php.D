<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    @vite('resources/css/app.css')
</head>
<body>
    @isset($employe)
    <div class=" w-100 h-100" >
        <header class=" bg-primary-subtle text-white p-3 " >
            Détailles de l'employé
        </header>
        <main class="p-3" >
            <table class="w-100" >
                <tbody>
                        <tr class="" >
                            <td class="pb-3" >
                                <span class="d-block  " ><strong>ID :</strong></span>
                                <span class="d-block" >{{$employe->id}}</span>
                            </td>
                            <td class="pb-3" >
                                <span class="d-block" ><strong>Matricule :</strong></span>
                                <span class="d-block" >{{$employe->matricule}}</span>
                            </td>                               
                        </tr>
                        <tr class="" >
                            <td class="pb-3">
                                <span class="d-block  " ><strong>CIN :</strong></span>
                                <span class="d-block" >{{$employe->cin}}</span>
                            </td>
                            <td class="pb-3">
                                <span class="d-block" ><strong>Email :</strong></span>
                                <span class="d-block" >{{$employe->email}}</span>
                            </td>                               
                        </tr>
                        <tr class="" >
                            <td class="pb-3">
                                <span class="d-block  " ><strong>Nom :</strong></span>
                                <span class="d-block" >{{$employe->nom}}</span>
                            </td>
                            <td class="pb-3">
                                <span class="d-block" ><strong>Prenom :</strong></span>
                                <span class="d-block" >{{$employe->prenom}}</span>
                            </td>                               
                        </tr>
                        <tr class="" >
                            <td class="pb-3">
                                <span class="d-block  " ><strong>Date d'embauche :</strong></span>
                                <span class="d-block" >{{$employe->date_embauche}}</span>
                            </td>
                            <td class="pb-3">
                                <span class="d-block" ><strong>Salaire :</strong></span>
                                <span class="d-block" >{{$employe->salaire}} DH</span>
                            </td>                               
                        </tr>
                        <tr class="" >
                            <td >
                                <a href="{{route('index')}}"><button class="btn btn-dark " >Retour à la list</button></a>
                            </td>
                        </tr>
                </tbody>
            </table>
        </main>

    </div>
    @endisset
</body>
</html>