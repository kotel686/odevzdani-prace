<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveCustomer
{
    /**
     * Handle an incoming request.
     * * Checks if the authenticated user has an active customer set in the session.
     * If they have only one customer, it auto-selects it. If they have multiple,
     * it redirects them to the customer selection screen.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $request->session()->has('active_customer_id')) {
            return $next($request);
        }

        $customers = $user->customers()->get();
        if ($customers->count() === 1) {
            $request->session()->put('active_customer_id', $customers->first()->id);

            return $next($request);
        }

        if ($customers->count() > 1) {
            if (! $request->routeIs('customer.select') && ! $request->routeIs('customer.set')) {
                return redirect()->route('customer.select');
            }
        }

        return $next($request);
    }
}
