@extends('layouts.app')

@section('content')
    <div style="max-width: 420px; margin: 0 auto;">
        <h1>Connexion</h1>

        <form action="{{ route('login.post') }}" method="POST" style="border: 1px solid #ccc; padding: 20px; border-radius: 5px;">
            @csrf

            <x-alerte type="info">
                Connectez-vous à votre espace Étudiant ou Entreprise.
            </x-alerte>

            <x-input name="nomUser" label="Nom d'utilisateur" type="text" :value="old('nomUser')" />
            <x-input name="mdpUser" label="Mot de passe" type="password" />

            <button type="submit" style="padding: 10px 15px; background: #0066cc; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-weight: bold;">
                Se connecter
            </button>

            <hr style="margin: 20px 0; border: 0; border-top: 1px solid #eee;">

            <p style="text-align: center; margin-bottom: 10px; font-size: 0.9em; font-weight: bold;">
                Pas encore de compte ? Inscrivez-vous :
            </p>

            <div style="display: flex; gap: 10px;">
                <a href="{{ route('etudiant.inscription') }}"
                   style="flex: 1; text-align: center; padding: 10px; background: #28a745; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em; font-weight: bold;">
                    Je suis un étudiant
                </a>
                <a href="{{ route('entreprise.inscription') }}"
                   style="flex: 1; text-align: center; padding: 10px; background: #333; color: white; text-decoration: none; border-radius: 4px; font-size: 0.9em; font-weight: bold;">
                    Je suis une entreprise
                </a>
            </div>
        </form>
    </div>
@endsection