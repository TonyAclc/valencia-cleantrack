<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Strictly enforce authentication, active (unblocked) status, and role isolation.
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
            'driver' => 'Barangay Driver Console',
            default => 'Portal',
        };

        if (!$user) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Unauthenticated. Please sign in first.'], 401);
            }
            return redirect()->guest(route('login', array_filter(['portal' => $portalKey])))
                ->with('info', "Please sign in with an authorized account to access the {$portalLabel}.");
        }

        // Immediately kick out accounts blocked/suspended by CENRO Admin or Barangay LGU
        if ($user->is_active === false) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Your account has been blocked/suspended.'], 403);
            }

            return redirect()->route('login')
                ->with('error', 'Your account has been blocked/suspended. Please contact CENRO Admin.');
        }

        if (!empty($roles) && !in_array($user->role, $roles, true)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Forbidden for your account role.'], 403);
            }

            $currentRoleLabel = match ($user->role) {
                'cenro_admin' => 'CENRO Admin',
                'barangay_lgu' => 'Barangay LGU',
                'driver' => 'Barangay Driver',
                default => 'User',
            };

            return redirect()->route('login', array_filter(['switch' => 1, 'portal' => $portalKey]))
                ->with('info', "You are currently signed in as {$currentRoleLabel}. Sign in with a {$portalLabel} account to open this portal.");
        }

        return $next($request);
    }
}
