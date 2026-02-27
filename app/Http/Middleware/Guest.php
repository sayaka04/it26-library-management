<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
class Guest
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        if(!auth::check()){
            return $next($request);
        }
        elseif(Auth::check() && Auth::user()->Is_Admin == 0){
            return redirect('/user/user-home');
            
        }elseif(Auth::check() && Auth::user()->Is_Admin == 1){
            return redirect('/admin/admin-home');
            
        }
        //prints UnAuthorized
        abort(401);

    }
}
