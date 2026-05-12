<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActivePartner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('partner.register');
        }

        if (! $user->partnerProfile) {
            return redirect()->route('partner.register');
        }

        if (! $user->isActivePartner()) {
            return redirect()->route('partner.pending');
        }

        return $next($request);
    }
}
