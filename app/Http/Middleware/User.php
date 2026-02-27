<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
class User
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::check() && Auth::user()->Is_Admin == 0){
            return $next($request);
        }elseif(Auth::check() && Auth::user()->Is_Admin == 1){
            return redirect('/admin/admin-home');
        }else{
            return redirect()->route('sign-in');
        }
        
        //prints UnAuthorized
        abort(401);

    }
}
