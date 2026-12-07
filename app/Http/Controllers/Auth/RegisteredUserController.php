<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Public registration is disabled.
 *
 * School accounts are provisioned by administrators through the Students,
 * Teachers, and Guardians sections of the admin portal. This controller is
 * kept as a defensive guard so the endpoint cannot create accounts if the
 * route is ever registered again by mistake.
 */
class RegisteredUserController extends Controller
{
    /**
     * Send visitors to the login page with an explanation.
     */
    public function create(): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->with('status', 'School accounts are provided by the school administrator. Contact your administrator if you need access.');
    }

    /**
     * Refuse any attempt to self-register.
     */
    public function store(Request $request): RedirectResponse
    {
        abort(403, 'Public account registration is disabled. School accounts are provided by the school administrator.');
    }
}
