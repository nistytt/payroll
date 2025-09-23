<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Permission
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
        if (Auth::check()) {
            $action_name = $request->route()->getActionName();
            $route_name = $request->route()->getName();
            $data = explode('.', $route_name);

            // switch ($data[1]) {
            //     case 'value':
            //         # code...
            //         break;
                
            //     default:
            //         # code...
            //         break;
            // }

            // dd(
            //     $array,
            //     $request->all(),
            //     $request->route()->getActionName(),
            //     $request->route()->getName(),
            //     $request->route(),
            //     Auth::user()->toArray()
            // );
        }

        // abort(401);
        // dd($request->all());
        return $next($request);
    }
}
