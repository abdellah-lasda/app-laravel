<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // afficher login
    public function showLogin(){
        return view('login');
    }

    // traitement login
    public function login(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if($user && $user->password === $request->password){
            // 🔥 stocker user en session
            session([
                'user_id' => $user->id,
                'user_email' => $user->email
            ]);

            return redirect('/dashboard')->with('success', 'Login successful');
        }

        return back()->with('error', 'Invalid credentials');
    }

    // dashboard
    public function dashboard(){
        if(!session()->has('user_id')){
            return redirect('/login')->with('error', 'Please login first');
        }

        return view('dashboard');
    }

    // logout
    public function logout(){
        session()->flush();
        return redirect('/login')->with('success', 'Logged out');
    }
}