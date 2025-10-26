<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use Illuminate\Support\Facades\Auth; 



class RegisterUserController extends Controller
{
    public function create(){

        return view('auth.register');
}

    public function store()
{
    $attributes = request()->validate([
        'name' => ['required'],
        'email' => ['required', 'email', 'max:254'],
        'password' => ['required', Password::min(6), 'confirmed'],
    ]);

    //  Hash password
    $attributes['password'] = bcrypt($attributes['password']);

    //  Create user
    $user = User::create($attributes);

    //  Log in the user
    Auth::login($user);

    return redirect('/jobs')->with('success', 'Registration successful!');
}

}
  