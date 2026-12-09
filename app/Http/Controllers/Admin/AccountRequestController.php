<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AccountRequestController extends Controller
{
    private const PROFILES = ['student' => Student::class, 'teacher' => Teacher::class, 'parent' => Guardian::class];

    public function index(): View
    {
        return view('admin.account-requests.index', [
            'requests' => User::where('status', 'pending')->oldest()->paginate(20),
            'profiles' => collect(self::PROFILES)->map(
                fn ($model) => $model::whereNull('user_id')->orderBy('first_name')->get()
            ),
        ]);
    }

    public function approve(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->status === 'pending', 404);

        // Admin accounts can never be granted from a signup request.
        $data = $request->validate([
            'role' => ['required', Rule::in(array_keys(self::PROFILES))],
            'profile' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data, $user) {
            if (! empty($data['profile'])) {
                [$type, $id] = array_pad(explode(':', $data['profile'], 2), 2, null);

                $profile = $type === $data['role']
                    ? self::PROFILES[$type]::whereNull('user_id')->find($id)
                    : null;

                if (! $profile) {
                    throw ValidationException::withMessages(['profile' => 'Pick an unlinked record that matches the role.']);
                }

                $profile->update(['user_id' => $user->id]);
            }

            $user->update(['role' => $data['role'], 'status' => 'active']);
        });

        return back()->with('success', "{$user->name} approved as {$data['role']}.");
    }

    public function reject(User $user): RedirectResponse
    {
        abort_unless($user->status === 'pending', 404);
        $user->delete();

        return back()->with('success', 'Request rejected and removed.');
    }
}
