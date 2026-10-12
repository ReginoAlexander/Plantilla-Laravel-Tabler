<?php

namespace App\Http\Controllers;

use App\Http\Requests\SignInRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class SignInController extends Controller
{
    public function index(){
        return view('signIn');
    }



    public function store(SignInRequest $request){
        $data = $request->validated();

        if(!Auth::attempt($data)){
            return back()->with('error', 'Credenciales incorrectas');
        }

        $request->session()->regenerate();

        return redirect('/dashboard');
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
