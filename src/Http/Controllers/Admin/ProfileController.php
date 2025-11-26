<?php

namespace LaraFlux\CmsCore\Http\Controllers\Admin;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.account.profile', compact('admin'));
    }

    public function update(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'site_title' => ['required', 'string', 'max:191'],
            'first_name' => ['nullable', 'string', 'max:191'],
            'last_name'  => ['nullable', 'string', 'max:191'],
            'username'   => ['required', 'string', 'max:191', 'unique:admins,username,' . $admin->id],
            'email'      => ['required', 'email', 'max:191', 'unique:admins,email,' . $admin->id],
        ]);

        try {
            $admin->first_name = $validated['first_name'] ?? $admin->first_name;
            $admin->last_name  = $validated['last_name'] ?? $admin->last_name;
            $admin->username   = $validated['username'];
            $admin->email      = $validated['email'];
            $admin->save();

            set_option('site_title', $validated['site_title']);

            return back()->withAlert(['success', 'Profile updated successfully']);
        } catch (\Throwable $e) {
            \Log::error('Admin profile update failed: ' . $e->getMessage());
            return back()->withAlert(['danger', 'Failed to update profile.']);
        }
    }

    public function password()
    {
        return view('admin.account.password');
    }

    public function updatePassword(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $request->validate([
            'current_password' => ['required', 'string', 'min:6'],
            'password'         => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if (! Hash::check($request->current_password, $admin->password)) {
            return back()->withAlert(['danger', 'Current password is incorrect.']);
        }

        try {
            $admin->password = Hash::make($request->password);
            $admin->save();
            return back()->withAlert(['success', 'Password updated successfully']);
        } catch (\Throwable $e) {
            \Log::error('Admin password change failed: ' . $e->getMessage());
            return back()->withAlert(['danger', 'Failed to update password.']);
        }
    }
}
