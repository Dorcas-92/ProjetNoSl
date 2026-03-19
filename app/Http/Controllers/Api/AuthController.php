<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // INSCRIPTION
    public function register(Request $request) {
        $fields = $request->validate([
            'name' => 'required|string',
            'email' => 'required|string|email',
            'password' => 'required|string|confirmed'
        ]);

        // Vérification manuelle MongoDB
        $userExists = User::where('email', $fields['email'])->first();
        if ($userExists) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Cet email est déjà utilisé.'], 422);
            }
            return back()->withErrors(['email' => 'Cet email est déjà utilisé.'])->withInput();
        }

        $user = User::create([
            'name' => $fields['name'],
            'email' => $fields['email'],
            'password' => Hash::make($fields['password'])
        ]);

        // Connecter l'utilisateur automatiquement pour le Web
        Auth::login($user);

        if (!$request->expectsJson()) {
            return redirect('/')->with('success', 'Bienvenue, ' . $user->name . ' !');
        }

        $token = $user->createToken('myapptoken')->plainTextToken;
        return response()->json(['user' => $user, 'token' => $token], 201);
    }

    // CONNEXION
    public function login(Request $request) {
        $fields = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string'
        ]);

        $user = User::where('email', $fields['email'])->first();

        if(!$user || !Hash::check($fields['password'], $user->password)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Identifiants incorrects'], 401);
            }
            return back()->withErrors(['email' => 'Identifiants incorrects'])->withInput();
        }

        // Créer la session pour le Web
        Auth::login($user);

        if (!$request->expectsJson()) {
            return redirect('/')->with('success', 'Heureux de vous revoir !');
        }

        $token = $user->createToken('myapptoken')->plainTextToken;
        return response()->json(['user' => $user, 'token' => $token], 200);
    }

    // DÉCONNEXION
    public function logout(Request $request) {
        // Supprimer les tokens (API)
        if ($request->user()) {
            $request->user()->tokens()->delete();
        }

        // Déconnexion de la session (Web)
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if (!$request->expectsJson()) {
            return redirect('/')->with('success', 'À bientôt !');
        }

        return response()->json(['message' => 'Déconnecté']);
    }
}