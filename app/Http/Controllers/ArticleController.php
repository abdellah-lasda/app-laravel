<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

use function PHPUnit\Framework\isNull;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::orderBy('prix','desc')->get();
        return view('index',compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            "designation"=>"required|string|min:3|max:100|unique:articles",
            "prix"=>"required|numeric|gt:0",
            "quantite"=>"required|integer|min:0"
        ]);
        
        Article::create($request->all());
        return redirect()->route('articles.index')->with('message','Article ajouter avec succes');
        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $article = Article::findOrFail($id);
        return view('show',compact('article'));
    }






    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = Article::findOrFail($id);
        return view('edit',compact("article")) ;
    }





    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "designation"=>"required|string|min:3|max:100|unique:articles",
            "prix"=>"required|numeric|gt:0",
            "quantite"=>"required|integer|min:0"
        ]);
        
        
        Article::find($id)->update($request->all());
        return redirect()->route('articles.index')->with('message',"l'article est bien modifier");
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Article::destroy($id);
        return redirect()->route('articles.index')->with('message',"l'article est bien supprimer");
    }





    public function searchForm()
    {
        return view('searchForm');
    }




    public function find(Request $request)
    {   
        // $data = $request->id ;

        $article = Article::find($request->id);
        if($article != null ) return view('searchForm',compact("article"));

        $message = "article not found";
        $id = $request->id;
        return view('searchForm',compact("message","id"));
        // return redirect()->route('articles.show',$request->id);
        
    }


    public function inscrire()
    {
        return view('inscription');
    }

    public function storeInscription(Request $request)
    {

        $request->validate([
            "nom"=>"required|string|min:3|max:50",
            "email"=>"required|email",
            "password"=>"required|min:8|same:passwordC",
            "passwordC"=>"required|min:8|same:password",
            "age"=>"required|integer|min:18|max:60",
            "photo"=>"nullable|image|max:2048|mimes:jpeg,png",
            "role"=>"required|in:admin,user,manager"
        ]);
        
        echo "tout les information son valides ";
        
    }


    public function reserver()
    {
        return view('reservation');
    }

    public function storeReservation(Request $request)
    {
        $request->validate([
            "nom"=>"required|string|min:3",
            "email"=>"required|email",
            "type"=>"required|in:simple,double,suite",
            "options"=>"nullable|array",
            "options.*"=>"in_:petit_dejeuner,parking,spa",
            "dateA"=>"required|date|after_or_equal:today",
            "dateD"=>"required|date|after:dateA",
        ]);
        
        echo "tout les information son valides ";
    }

}
