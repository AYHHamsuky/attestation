<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Role hierarchy for permission escalation.
     * Higher-level roles inherit access to lower-level role routes.
     */
    private const ROLE_HIERARCHY = [
        'superadmin' => ['superadmin', 'admin', 'qhse', 'hod', 'employee'],
        'admin' => ['admin', 'qhse', 'hod', 'employee'],
        'qhse' => ['qhse', 'employee'],
        'hod' => ['hod', 'employee'],
        'employee' => ['employee'],
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $userRole = auth()->user()->role;

        // Check if user's role or any inherited role matches the required roles
        if ($this->hasRequiredRole($userRole, $roles)) {
            return $next($request);
        }

        abort(403, 'You do not have permission to access this resource.');
    }

    /**
     * Determine if the user's role grants access to any of the required roles.
     */
    private function hasRequiredRole(string $userRole, array $requiredRoles): bool
    {
        // Get all roles the user has access to via hierarchy
        $accessibleRoles = self::ROLE_HIERARCHY[$userRole] ?? [$userRole];

        // Check if any required role is in the user's accessible roles
        return count(array_intersect($requiredRoles, $accessibleRoles)) > 0;
    }
}
