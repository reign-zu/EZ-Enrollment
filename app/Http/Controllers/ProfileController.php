<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $this->authenticatedUser($request);

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $attributes = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'course' => [
                'nullable',
                'string',
                'max:255',
                Rule::requiredIf($user->role === 'student'),
                Rule::prohibitedIf($user->role === 'teacher'),
            ],
            'current_password' => [
                'nullable',
                'required_with:password,password_confirmation',
                'current_password',
            ],
            'password' => [
                'nullable',
                'required_with:current_password',
                'string',
                'min:8',
                'confirmed',
            ],
            'password_confirmation' => ['nullable', 'required_with:password'],
        ]);

        $user->fill([
            'name' => $attributes['name'],
            'email' => $attributes['email'],
            'course' => $user->role === 'student' ? $attributes['course'] : null,
        ]);

        $passwordUpdated = filled($attributes['password'] ?? null);

        if ($passwordUpdated) {
            $user->password = Hash::make($attributes['password']);
        }

        $user->save();

        return redirect()->route('profile.edit')->with(
            'success',
            $passwordUpdated ? 'Profile and password updated successfully.' : 'Profile updated successfully.',
        );
    }

    public function deactivate(Request $request): RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ]);

        DB::transaction(function () use ($user): void {
            $user->update(['is_active' => false]);

            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'user.deactivated',
                'entity_type' => 'user',
                'entity_id' => $user->id,
                'details' => ['role' => $user->role],
            ]);
        });

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Your account has been deactivated. Your history has been preserved.');
    }

    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }
}
