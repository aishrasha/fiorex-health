<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // $user = $request->user();

        // if (! $user) {
        //     return redirect()->route('login')->with('error', 'Please login first.');
        // }

        // // Convert "admin,customer" → ["admin","customer"]
        // $allowedRoles = explode(',', $roles);

        // // Check role
        // if (! in_array($user->role, $allowedRoles)) {
        //     return redirect()->route('login')->with('error', 'Unauthorized Access');
        // }

        return $next($request);
    }
}
