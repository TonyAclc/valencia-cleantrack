<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Strictly enforce that the authenticated user matches the portal's required role.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $requiredRole = $roles[0] ?? null;

        $portalKey = match ($requiredRole) {
            'cenro_admin' => 'admin',
            'barangay_lgu' => 'barangay',
            'driver' => 'driver',
            default => null,
        };

        $portalLabel = match ($requiredRole) {
            'cenro_admin' => 'CENRO Admin Command Center',
            'barangay_lgu' => 'Barangay LGU Portal',
            'driver' => 'Compactor Driver Console',
            default => 'Portal',
        };

        if (!$user) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Unauthenticated. Please sign in first.'], 401);
            }
            return redirect()->guest(route('login', array_filter(['portal' => $portalKey])))
                ->with('info', "Please sign in with an authorized account to access the {$portalLabel}.");
        }

        if (!empty($roles) && !in_array($user->role, $roles, true)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Forbidden for your account role.'], 403);
            }

            $currentRoleLabel = match ($user->role) {
                'cenro_admin' => 'CENRO Admin',
                'barangay_lgu' => 'Barangay LGU',
                'driver' => 'Compactor Driver',
                default => 'User',
            };

            return redirect()->route('login', array_filter(['switch' => 1, 'portal' => $portalKey]))
                ->with('info', "You are currently signed in as {$currentRoleLabel}. Sign in with a {$portalLabel} account to open this portal.");
        }

        return $next($request);
    }
}
