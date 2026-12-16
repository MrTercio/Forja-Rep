<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\CountryList;
use App\Support\EmailAddress;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register', ['countries' => CountryList::options()]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => EmailAddress::normalize($request->input('email'))]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:40'],
            'email' => ['bail', 'required', 'string', 'email', 'max:255', function (string $attribute, string $value, \Closure $fail): void {
                if (User::query()->whereRaw('LOWER(email) = ?', [EmailAddress::normalize($value)])->exists()) {
                    $fail('Ya existe una cuenta con ese correo electrónico.');
                }
            }],
            'country_code' => ['required', 'in:'.implode(',', array_keys(CountryList::options()))],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'country_code' => $validated['country_code'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}