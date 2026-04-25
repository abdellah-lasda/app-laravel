<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AgeRestriction
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $age = $request->query('age');
        if(!$age){
            return response('Veuillez indiquer votre age');
        }
        else if (! is_numeric($age)){
            return response('Accès interdit aux mineurs');
        }
        else if ($age < 18){
            return response('Accès interdit aux mineurs');
        }
        else{
            return $next($request);
        }
    }
}
