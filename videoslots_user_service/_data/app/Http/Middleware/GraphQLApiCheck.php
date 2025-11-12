<?php

namespace App\Http\Middleware;

use Closure;
use Config;
use Response;

class GraphQLApiCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $key = $request->header('X-API-KEY');        

        if($key == '1234'){
            return $next($request);
        }

        return Response::json(['success' => false, 'errors' => ['Client KEY is not valid or header X-API-KEY not defined.']], 201);                
    }
}
