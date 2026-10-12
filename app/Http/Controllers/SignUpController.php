<?php

namespace App\Http\Controllers;

use App\Http\Requests\SignUpRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;

class signUpController extends Controller
{
    public function index(){
        return view('signUp');
    }

    public function store(SignUpRequest $request){
        $data = $request->validated();

        $user = User::create($data);


        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
