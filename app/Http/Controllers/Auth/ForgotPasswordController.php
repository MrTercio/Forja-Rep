<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\EmailAddress;
use App\Support\PasswordResetMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;
use Throwable;

class ForgotPasswordController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(['email' => ['required', 'string', 'email', 'max:255']]);

        if (! PasswordResetMail::isConfigured()) {
            return back()->with('reset_error', 'El envío de enlaces no está disponible en este momento. Inténtalo más tarde.');
        }

        try {
            Password::sendResetLink(['email' => EmailAddress::normalize($validated['email'])]);
        } catch (Throwable $exception) {
            // Never log addresses, credentials or reset tokens.
            Log::warning('Password reset request failed.', ['exception_type' => $exception::class]);
        }

        // Give the same response for unknown, throttled and existing accounts.
        return back()->with('status', 'Si existe una cuenta con ese correo, recibirás un enlace para restablecer la contraseña.');
    }
}
