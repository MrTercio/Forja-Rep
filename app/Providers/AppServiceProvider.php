<?php

namespace App\Providers;

use App\Support\CaseInsensitiveUserProvider;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Auth::provider('case-insensitive-eloquent', function ($app, array $config) {
            return new CaseInsensitiveUserProvider($app['hash'], $config['model']);
        });

        ResetPassword::createUrlUsing(function (User $user, string $token): string {
            return rtrim((string) config('app.url'), '/').route('password.reset', [
                'token' => $token,
                'email' => $user->getEmailForPasswordReset(),
            ], false);
        });

        Gate::define('manage-exercises', fn (User $user): bool => $user->role === 'admin');
    }
}