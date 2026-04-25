<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

use function Symfony\Component\Clock\now;

class PageLogger
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $date= date('Y-m-d') ;
        $heur= date('H-i-s') ;
        $ip = $request->ip();
        $url = $request->url();
        $methode = $request->method() ;

        Log::info(" ip:$ip | url:'$url' | methode:$methode | date:$date | heure:$heur");
        
        return $next($request);
    }
}
