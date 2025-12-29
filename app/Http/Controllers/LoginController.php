<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        
        $utilisateur = Utilisateur::where('email', $request->email)->first();

        if ($utilisateur && Hash::check($request->password, $utilisateur->password)) {
            Session::put('user_id', $utilisateur->id);
            Session::put('user_name', $utilisateur->firstName . ' ' . $utilisateur->lastName);
            Session::put('user_email', $utilisateur->email);
            Session::put('user_grade', $utilisateur->grade);
            
            
            return redirect()->route('admin.utilisateurs')
                ->with('success', 'Connexion réussie ! Bienvenue ' . $utilisateur->firstName . ' ' . $utilisateur->lastName);
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Les identifiants ne correspondent pas.']);
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('welcome')
            ->with('success', 'Vous avez été déconnecté avec succès.');
    }
}

