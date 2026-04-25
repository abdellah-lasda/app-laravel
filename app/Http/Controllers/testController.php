<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class testController extends Controller
{
    public function test1 (){
        echo "test 1" ;
    }
    public function test2 (){
        echo "test 2" ;
    }
    public function test3 (){
        echo "test 3" ;
    }
    public function test4 (){
        echo "test 4" ;
    }

    public function service (){
        echo "page service" ;
    }
    public function contact (){
        echo "page contact" ;
    }

    public function home (){
        echo "page home" ;
    }
    public function statistiques (){
        echo "page statistiques" ;
    }



    
    public function login (){
        echo "page login" ;
    }
    public function register (){
        echo "page register" ;
    }
}
