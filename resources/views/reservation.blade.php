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
    <form  method="POST" class="bg-white"  action="{{route("utilisateur.storeReservation")}}">
        @csrf
        @method("POST")
        <h1 class=" w-100 bg-primary p-2 text-white " >Réservation Hotel </h1>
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
                <label for="type" class="form-label">type de chambre</label>
                <div class="d-flex gap-3" >
                    <input type="radio" @if(old('type')==="simple") checked @endif value='simple' name="type" class=" @error("type") is-invalid @enderror  ">Simple
                    <input type="radio" @if(old('type')==="double") checked @endif value='double' name="type" class=" @error("type") is-invalid @enderror  ">Double
                    <input type="radio" @if(old('type')==="suite") checked @endif value='suite' name="type" class=" @error("type") is-invalid @enderror  ">Suite
                </div>
                @error("type")
                    <span class="text-danger fs-6" > {{$message}} </span>
                @enderror
            </li>
            <li>
                <label for="" class="form-label">Options</label>
                <div class="d-flex gap-3" >
                    <input type="checkbox" @if( is_array(old("options")) && in_array("petit_dejeuner",old("options"))) checked @endif  value="petit_dejeuner" name="options[]" id="" class="form-check  @error("options") is-invalid @enderror "><span class="px-2" >Petit dejeuner</span>
                    <input type="checkbox" @if( is_array(old("options")) && in_array("parking",old("options"))) checked @endif  value="parking" name="options[]" id="" class=" form-check  @error("options") is-invalid @enderror "><span class="px-2" >Parking</span>
                    <input type="checkbox" @if( is_array(old("options")) && in_array("spa",old("options"))) checked @endif  value="spa" name="options[]" id="" class=" form-check  @error("options") is-invalid @enderror "><span class="px-2" >Spa</span>
                </div>
                @error("options")
                    <span class="invalid-feedback" > {{$message}} </span>
                @enderror
            </li>
            <li>
                <label for="" class="form-label">Date d'arrivée</label>
                <input type="date" value='{{old("dateA")}}' name="dateA" class="form-control  @error("dateA") is-invalid @enderror  ">
                @error("dateA")
                    <span class="invalid-feedback" > {{$message}} </span>
                @enderror
            </li>
            <li>
                <label for="" class="form-label">Date de départ</label>
                <input type="date" value='{{old("dateD")}}' name="dateD" class="form-control  @error("dateD") is-invalid @enderror  ">
                @error("dateD")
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