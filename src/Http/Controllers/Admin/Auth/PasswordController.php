<?php

namespace LaraFlux\CmsCore\Http\Controllers\Admin\Auth;

use Illuminate\Routing\Controller;
use LaraFlux\CmsCore\Models\Admin;
use LaraFlux\CmsCore\Models\AdminPasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;

class PasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('admin.auth.forgot');
    }

    public function sendCode(Request $request)
    {
        $request->validate(['email' => ['required','email']]);
        $email = $request->email;
        $admin = Admin::where('email', $email)->first();
        if (! $admin) {
            return back()->withErrors(['email' => 'No admin found with this email.']);
        }

        $code = get_random_numbers(6);
        $expiresAt = Carbon::now()->addMinutes(15);

        AdminPasswordReset::updateOrCreate(
            ['email' => $email],
            ['code' => $code, 'expires_at' => $expiresAt]
        );

        $subject = 'Admin Password Reset Code';
        $message = "Your admin password reset code is: {$code}. It expires in 15 minutes.";
        // $headers = "From: Your Company <no-reply@example.com>" . "\r\n";
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        if (! mail($email, $subject, $message, $headers)) {
            \Log::error('Failed to send reset code');
            return back()->withAlert(['danger', 'Failed to send verification code. Please try again.']);
        }

        session(['admin.password_reset.email' => $email]);
        return redirect()->route('admin.password.verify.form')->withAlert(['success', 'Verification code sent to your email.']);
    }

    public function showVerifyForm()
    {
        if (! session()->has('admin.password_reset.email')) {
            return redirect()->route('admin.password.forgot');
        }
        $email = session('admin.password_reset.email');
        return view('admin.auth.verify', compact('email'));
    }

    public function verifyCode(Request $request)
    {
        $request->validate(['code' => ['required','string','min:4','max:16']]);
        $email = session('admin.password_reset.email');
        if (! $email) {
            return redirect()->route('admin.password.forgot');
        }

        $record = AdminPasswordReset::where('email', $email)->first();
        if (! $record || $record->code !== $request->code) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }
        if (Carbon::now()->gt($record->expires_at)) {
            return back()->withErrors(['code' => 'Verification code has expired.']);
        }

        session(['admin.password_reset.verified' => true]);
        return redirect()->route('admin.password.reset.form');
    }

    public function showResetForm()
    {
        $email = session('admin.password_reset.email');
        $verified = session('admin.password_reset.verified');
        if (! $email || ! $verified) {
            return redirect()->route('admin.password.forgot');
        }
        return view('admin.auth.reset');
    }

    public function update(Request $request)
    {
        $request->validate([
            'password' => ['required','string','min:6','confirmed']
        ]);

        $email = session('admin.password_reset.email');
        $verified = session('admin.password_reset.verified');
        if (! $email || ! $verified) {
            return redirect()->route('admin.password.forgot');
        }

        $admin = Admin::where('email', $email)->first();
        if (! $admin) {
            return redirect()->route('admin.password.forgot');
        }

        $admin->password = Hash::make($request->password);
        $admin->save();

        AdminPasswordReset::where('email', $email)->delete();
        session()->forget(['admin.password_reset.email','admin.password_reset.verified']);

        return redirect()->route('admin.login')->withAlert(['success', 'Password has been updated. Please login.']);
    }
}

