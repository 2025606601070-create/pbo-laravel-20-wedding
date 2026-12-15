<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;

class UserMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || $request->user()->role !== 'User') {
            abort(403, 'Halaman ini khusus konsumen/user.');
        }
        return $next($request);
    }
}
