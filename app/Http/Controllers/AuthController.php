<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showregister(){
        return view('auth.register');
    }
    public function showlogin(){
         return view('auth.login');
    }
    public function register(Request $request){
        $validated=$request->validate([
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|confirmed'
        ]);

        $user=User::create($validated);
        Auth::login($user);

        return redirect()->route('auth.showlogin');
    }
    public function login(Request $request){
        $credentials=$request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        if(auth::attempt($credentials)){
            $request->session()->regenerate();
            return redirect()->intended(route('berandaindex'));
        }
        throw ValidationException::withMessages([
            'email'=>'email/password salah'
        ]);
    }
    public function logout(Request $request){
        auth::logout();
        $request->session()->invalidate(); 
        $request->session()->regenerateToken(); 

        return redirect()->route('auth.showlogin');
    }
}
