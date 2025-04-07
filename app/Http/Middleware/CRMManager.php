<?php

namespace App\Http\Middleware;

use Closure;

class CRMManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     * 
     */
    public function handle($request, Closure $next)
    {
        if(Auth::user()->roles[0]->slug!="crm-manager")
        {
            abort(403);
        }
        return $next($request);
    }
}
