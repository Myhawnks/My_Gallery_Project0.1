<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Role;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) 
        {
            return redirect('/')->withErrors([
                'email' => 'Silahkan Login Terlebih Dahulu',
            ]);
        }

        $roleName = Role::find(Auth::user()->role_id)->name;
        if (!in_array($roleName, $roles)) 
        {
            return back();
        }

        return $next($request);
    }
}
