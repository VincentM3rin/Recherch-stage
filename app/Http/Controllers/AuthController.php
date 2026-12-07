<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.connexion');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nomUser' => 'required',
            'mdpUser' => 'required',
        ]);

        $user = User::where('nomUser', $request->nomUser)->first();

        if ($user && Hash::check($request->mdpUser, $user->mdpUser)) {
            Auth::login($user);
            $request->session()->regenerate();

            if ($user->role === 'entreprise') {
                return redirect()->intended('/entreprise/dashboard');
            }

            return redirect()->intended('/etudiant/dashboard');
        }

        return back()->withErrors([
            'nomUser' => 'Nom d\'utilisateur ou mot de passe incorrect.',
        ])->withInput($request->only('nomUser'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}