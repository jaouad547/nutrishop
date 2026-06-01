<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check session first
        if (Session::has('applocale')) {
            $locale = Session::get('applocale');
        }
        // Check cookie
        elseif (Cookie::has('applocale')) {
            $locale = Cookie::get('applocale');
            Session::put('applocale', $locale);
        }
        // Default to config locale
        else {
            $locale = config('app.locale', 'en');
            Session::put('applocale', $locale);
        }
        
        App::setLocale($locale);
        return $next($request);
    }
}
