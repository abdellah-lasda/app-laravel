<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employe;

class EmployeController extends Controller
{
    public function index(){
        $employes = Employe::all();
        return view("index",compact("employes"));
    }

    public function show($id){
        $employe = Employe::findOrFail($id) ;
        return view("show",compact("employe"));
    }
}
