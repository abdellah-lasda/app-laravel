<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WorkingHours
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $date = date('N');
        $heur =  date('H')  ;
        $ip = $request->ip() ;
        $ips = ['127.0.0.1'];

        if(in_array($ip,$ips)){
            return $next($request);
        }

        if($heur >= 9 && $heur < 18 ){
            return $next($request);
        }
        else if ( $date >= '6'){
            return response('Fermé pour la weekend');
        }
        else{
            return response('Fermé pour la journée');
        }

        
    }
}
