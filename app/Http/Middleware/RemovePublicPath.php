<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RemovePublicPath
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $url = $request->url();
        if (strpos($url, "//www.") !== false) {
            $url = str_replace('www.', '/', $url);
            if (strpos($url, '/public') !== false) {
                $url = str_replace('/public/', '/', $url);
                return redirect($url, 301);
            } else {
                return redirect($url, 301);
            }
        }

        if (strpos($url, '/public') !== false) {
            $url = str_replace('/public/', '/', $url);
            return redirect($url, 301);
        }

        return $next($request);
    }
}
