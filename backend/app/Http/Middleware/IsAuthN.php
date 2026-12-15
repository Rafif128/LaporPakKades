<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAuthN
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //kondisional jika IsAuthn == false maka akan redirect ke halaman register, jika true akan diarahkan ke halaman selanjutnya sesuai dengan route
        if(!$request->authenticated){
            return redirect('/register');
        }
        else{
            return $next($request);
        }
    }
}
