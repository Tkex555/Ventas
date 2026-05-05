<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Auth\Events\Verified;

class VerifyEmailController extends Controller
{
    /**
     * Show the email verification notice.
     */
    public function __invoke(Request $request): RedirectResponse|View
    {
        return $request->user()->hasVerifiedEmail()
                    ? redirect()->intended('/')
                    : view('auth.verify-email');
    }

    /**
     * Mark the authenticated user's email address as verified.
     */
    public function verify(Request $request, string $id, string $hash): RedirectResponse
    {
        $user = $request->user();

        // Validate the ID and hash
        if (! hash_equals((string) $id, (string) $user->getKey())) {
            throw ValidationException::withMessages([
                'hash' => ['The provided verification link is invalid.'],
            ]);
        }

        if (! hash_equals((string) $hash, (string) sha1($user->getEmailForVerification()))) {
            throw ValidationException::withMessages([
                'hash' => ['The provided verification link is invalid.'],
            ]);
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended('/');
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return redirect()->intended('/')->with('verified', true);
    }

    /**
     * Resend the email verification notification.
     */
    public function sendVerificationEmail(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended('/');
        }

        if (RateLimiter::tooManyAttempts('verification-email.' . $request->user()->id, 6)) {
            return back()->withErrors([
                'email' => trans('auth.throttle', ['seconds' => 60, 'minutes' => 1]),
            ]);
        }

        $request->user()->sendEmailVerificationNotification();

        RateLimiter::hit('verification-email.' . $request->user()->id, 60);

        return back()->with('resent', true);
    }
}