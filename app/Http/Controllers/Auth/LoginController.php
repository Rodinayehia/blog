<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $loginInfo = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($loginInfo)) {               
            $request->session()->regenerate();           
            return redirect()->intended(route('posts.index'));
        }

        return back()->withErrors([
            'email' => 'invalid data provided',
        ])->onlyInput('email');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();              
        $request->session()->regenerateToken();          
        return redirect()->route('posts.index');
    }
}
