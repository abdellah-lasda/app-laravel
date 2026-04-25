<?php

use App\Http\Controllers\testController;
use Illuminate\Support\Facades\Route;


route::get('/test1',[testController::class,'test1']);
route::get('/test2',[testController::class,'test2']);
route::get('/test3',[testController::class,'test3']);
route::get('/test4',[testController::class,'test4']);


Route::middleware('working.hours')->group(function (){
    route::get('/service',[testController::class,'service']);
    route::get('/contact',[testController::class,'contact']);
});

route::get('/home',[testController::class,'home']);
route::get('/statistiques',[testController::class,'statistiques']);

route::get('/login',[testController::class,'login'])->middleware('log.page');
route::get('/register',[testController::class,'register'])->middleware('log.page');
