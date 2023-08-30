<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RegisterAcess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        //verifica se o utilizador tem o nivel de permissão registado ou acima
        if(auth()->check() && (auth()->user()->user_level == 'registado' || auth()->user()->user_level == 'normal' || auth()->user()->user_level == 'hard' || auth()->user()->user_level == 'superuser')){
            return $next($request);
        }
        
        abort(403, 'Acesso não autorizado.');
    }
}
