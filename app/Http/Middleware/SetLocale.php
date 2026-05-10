<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * Resolution order:
     *   1. An explicit session `locale` (e.g. the user just switched the UI).
     *   2. The authenticated user's stored `locale` preference.
     *   3. The application default (untouched).
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Session::has('locale')) {
            App::setLocale(Session::get('locale'));
        } elseif (($user = $request->user()) && ! empty($user->locale)) {
            App::setLocale($user->locale);
        }

        return $next($request);
    }
}
