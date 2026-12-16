<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        $isSwitching = $request->boolean('switch');
        $requestedPortal = $request->query('portal');

        if (Auth::check() && !$isSwitching) {
            return $this->redirectByRole(Auth::user()->role);
        }

        $currentPortalUrl = Auth::check() ? $this->portalUrlForRole(Auth::user()->role) : null;
        $barangays = Barangay::orderBy('name')->get(['slug', 'name', 'truck_unit', 'driver_name']);

        return view('auth.login', compact('requestedPortal', 'isSwitching', 'currentPortalUrl', 'barangays'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Enforce Account Block / Suspension
            if ($user->is_active === false) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()
                    ->withErrors(['email' => 'This account has been blocked/suspended by CENRO Admin. Contact Valencia CENRO for assistance.'])
                    ->onlyInput('email');
            }

            $request->session()->regenerate();
            return redirect($this->portalUrlForRole($user->role));
        }

        return back()
            ->withErrors(['email' => 'Invalid email or password. Please check your credentials or use the portal directory below.'])
            ->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been securely signed out.');
    }

    private function portalUrlForRole(?string $role): string
    {
        return match ($role) {
            'cenro_admin' => route('admin.dashboard'),
            'barangay_lgu' => route('barangay.portal'),
            'driver' => route('driver.console'),
            default => route('landing'),
        };
    }

    private function redirectByRole(?string $role): RedirectResponse
    {
        return redirect($this->portalUrlForRole($role));
    }
}
