<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class isAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {


        // Extra auth check here as a fallback.
        // If the route loses the 'auth' middleware, this still protects access.
        if(!auth()->check() || auth()->user()->role !== 'admin'){
            abort(403);
      
        }

        //  if(auth()->user()->role !== 'admin'){
        //     abort(403, 'Forbidden');
      
        // }

            return $next($request);
        
      
    }
}
