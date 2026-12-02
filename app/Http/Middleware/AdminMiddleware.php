<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => __('app.unauthorized')], 403);
            }

            return redirect()->route('admin.login')
                ->with('error', __('app.admin_access_required'));
        }

        return $next($request);
    }
}
