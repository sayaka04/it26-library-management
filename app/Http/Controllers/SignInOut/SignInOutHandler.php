<?php

namespace App\Http\Controllers\signinOut;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class SignInOutHandler{

    public function authenticate($username, $password) {

        $user = User::where('username', $username)->first();

        if ($user && Hash::check($password, $user->Password)) {
            Auth::login($user);
        }
    }

    public function goToPortal(){
        // Check if the user is authenticated
        if (Auth::check() && Auth::user()->Is_Admin == 0) {
            
            return redirect('/user/user-home');
        }
        elseif (Auth::check() && Auth::user()->Is_Admin == 1) {
            return redirect('/admin/admin-home');
        }
        else {
            abort(404);
        }
    }


}
