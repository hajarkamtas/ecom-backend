<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function check(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'pass'  => 'required'
        ]);

        // email existe bien dans la table
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('msg', 'Email incorrect');
        }

        // accepte md5 OU mot de passe en clair (pour ton projet)
        if (
            $user->password !== md5($request->pass) &&
            $user->password !== $request->pass
        ) {
            return back()->with('msg', 'Mot de passe incorrect');
        }

        // Connexion OK
        $request->session()->put('email', $user->email);
        $request->session()->put('priv', $user->priv);

        return redirect()->route('products.index');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['email', 'priv', 'cart']);
        return redirect()->route('auth.login');
    }
}
