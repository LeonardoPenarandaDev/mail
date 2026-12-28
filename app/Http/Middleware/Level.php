<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Level
{
    /**
     * Permite el paso solo a los niveles indicados, por ejemplo: level:tatausaha,kepsek
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$levels): Response
    {
        if (in_array($request->user()->level, $levels, true)) {
            return $next($request);
        }else{
            return abort(403);
        }

    }
}
