<?php

namespace App\Support;

use Closure;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Support\Arrayable;

class CaseInsensitiveUserProvider extends EloquentUserProvider
{
    public function retrieveByCredentials(#[\SensitiveParameter] array $credentials)
    {
        if (! array_key_exists('email', $credentials)) {
            return parent::retrieveByCredentials($credentials);
        }

        if (! is_string($credentials['email'])) {
            return null;
        }

        $query = $this->newModelQuery()
            ->whereRaw('LOWER(email) = ?', [EmailAddress::normalize($credentials['email'])]);

        unset($credentials['email']);

        foreach ($credentials as $key => $value) {
            if (str_contains($key, 'password')) {
                continue;
            }

            if ($value instanceof Closure) {
                $value($query);
            } elseif (is_array($value) || $value instanceof Arrayable) {
                $query->whereIn($key, $value);
            } else {
                $query->where($key, $value);
            }
        }

        // Do not select an arbitrary account if legacy addresses differ only by case.
        $matches = $query->limit(2)->get();

        return $matches->count() === 1 ? $matches->first() : null;
    }
}
