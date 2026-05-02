<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePaidBeforeRegister
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->has('selected_plan') && ! $request->has('plan')) {
            return redirect()->route('pricing')->with('error', 'Por favor, selecciona un plan para continuar.');
        }

        if ($request->has('plan')) {
            $request->session()->put('selected_plan', $request->query('plan'));
        }

        return $next($request);
    }
}
