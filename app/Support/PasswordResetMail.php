<?php

namespace App\Support;

class PasswordResetMail
{
    public static function isConfigured(): bool
    {
        $mailer = config('mail.default');
        $transport = is_string($mailer) ? config('mail.mailers.'.$mailer.'.transport') : null;
        $from = config('mail.from.address');
        $url = config('app.url');
        $parts = is_string($url) ? parse_url($url) : false;

        if (! $transport || in_array($transport, ['log', 'array', 'failover', 'roundrobin'], true)
            || ! is_string($from) || ! filter_var($from, FILTER_VALIDATE_EMAIL)
            || str_ends_with(strtolower($from), '@example.com')
            || ! is_array($parts) || ! isset($parts['scheme'], $parts['host'])
            || ! in_array(strtolower($parts['scheme']), ['http', 'https'], true)) {
            return false;
        }

        if (app()->isProduction() && (
            strtolower($parts['scheme']) !== 'https'
            || in_array(strtolower($parts['host']), ['localhost', '127.0.0.1', '::1'], true)
        )) {
            return false;
        }

        if ($transport === 'resend') {
            $key = config('services.resend.key');

            if (! is_string($key) || trim($key) === '') {
                return false;
            }
        }

        if ($transport === 'smtp' && app()->isProduction()) {
            $host = config('mail.mailers.'.$mailer.'.host');

            if (! is_string($host) || $host === ''
                || in_array(strtolower($host), ['localhost', '127.0.0.1', '::1'], true)) {
                return false;
            }
        }

        return true;
    }
}
