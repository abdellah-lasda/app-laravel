<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>Document</title>
</head>
<body class=" p-3 bg-body-tertiary " >
    <form  method="POST" class="bg-white"  action="{{route("utilisateur.store")}}">
        @csrf
        @method("POST")
        <h1 class=" w-100 bg-primary p-2 text-white " >Créer un utilisateur </h1>
        <ul class=" p-2 list-unstyled ">

            @if ($errors->any())
                <ul class="alert alert-danger px-5 " >
                    @foreach ($errors->all() as $e )
                        <li> {{$e}} </li>
                    @endforeach
                </ul>
            @endif

            <li>
                <label for="" class="form-label">Nom</label>
                <input type="text" value='{{old("nom")}}' name="nom" class="form-control  @error("nom") is-invalid @enderror  ">
                @error("nom")
                    <span class="invalid-feedback" > {{$message}} </span>
                @enderror
            </li>
            <li>
                <label for="" class="form-label">email</label>
                <input type="text" value='{{old("email")}}' name="email" class="form-control @error("email") is-invalid @enderror  ">
                @error("email")
                    <span class="invalid-feedback" > {{$message}} </span>
                @enderror
            </li>
            <li>
                <label for="" class="form-label">mot de passe</label>
                <input type="text" value='{{old("password")}}' name="password" class="form-control  @error("password") is-invalid @enderror  ">
                @error("password")
                    <span class="invalid-feedback" > {{$message}} </span>
                @enderror
            </li>
            <li>
                <label for="" class="form-label">Confirmer mot de passe</label>
                <input type="text" value='{{old("passwordC")}}' name="passwordC" class="form-control  @error("password") is-invalid @enderror  ">
                @error("passwordC")
                    <span class="invalid-feedback" > {{$message}} </span>
                @enderror
            </li>
            <li>
                <label for="" class="form-label">age</label>
                <input type="text" value='{{old("age")}}' name="age" class="form-control  @error("age") is-invalid @enderror  ">
                @error("age")
                    <span class="invalid-feedback" > {{$message}} </span>
                @enderror
            </li>
            <li>
                <label for="" class="form-label">role</label>
                <select class="form-select  @error("role") is-invalid @enderror"  selected="{{old('role')}}"  name="role" id="">
                    <option  value="">-- Choisire un role</option>
                    <option @if(old('role') === "admin") selected @endif value="admin">admin</option>
                    <option @if(old('role') === "user") selected @endif value="user">user</option>
                    <option @if(old('role') === "manager") selected @endif value="manager">manager</option>
                </select>
                @error("role")
                    <span class="invalid-feedback" > {{$message}} </span>
                @enderror
            </li>
            <li>
                <label for="" class="form-label">Photo</label>
                <input type="file" value='{{old("file")}}' name="photo" class="form-control  @error("photo") is-invalid @enderror  ">
                @error("photo")
                    <span class="invalid-feedback" > {{$message}} </span>
                @enderror
            </li>
        </ul>
        <div>
            <button class="btn btn-light" >Retour</button>
            <button type="submit" class="btn btn-success" >Enregistrer</button>
        </div>
    </form>
</body>
</html>