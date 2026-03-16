<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStoreOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (! $user || ! $user->isStoreOwner()) {
            abort(403, 'غير مصرح. يجب أن تكون صاحب متجر معتمد.');
        }
        if (! $user->store?->isApproved()) {
            return redirect()->route('my.pending');
        }

        return $next($request);
    }
}
