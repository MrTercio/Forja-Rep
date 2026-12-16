<?php

// Vercel functions have a read-only filesystem except for /tmp.
$setEnvironment = static function (string $name, string $value): void {
    putenv($name.'='.$value);
    $_ENV[$name] = $value;
    $_SERVER[$name] = $value;
};

foreach ([
    'APP_CONFIG_CACHE' => '/tmp/gymverse-config.php',
    'APP_EVENTS_CACHE' => '/tmp/gymverse-events.php',
    'APP_PACKAGES_CACHE' => '/tmp/gymverse-packages.php',
    'APP_ROUTES_CACHE' => '/tmp/gymverse-routes.php',
    'APP_SERVICES_CACHE' => '/tmp/gymverse-services.php',
    'VIEW_COMPILED_PATH' => '/tmp/gymverse-views',
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
] as $name => $value) {
    $setEnvironment($name, $value);
}

foreach ([
    'LOG_CHANNEL' => 'stderr',
    'SESSION_DRIVER' => 'database',
    'SESSION_SECURE_COOKIE' => 'true',
    'CACHE_STORE' => 'database',
    'QUEUE_CONNECTION' => 'sync',
    'MAIL_MAILER' => 'array',
] as $name => $value) {
    if (getenv($name) === false && ! isset($_ENV[$name]) && ! isset($_SERVER[$name])) {
        $setEnvironment($name, $value);
    }
}

// Prefer the platform's trusted CA bundle for remote MySQL connections.
if (! getenv('MYSQL_ATTR_SSL_CA')) {
    $certLocations = openssl_get_cert_locations();
    foreach ([
        $certLocations['default_cert_file'] ?? '',
        '/etc/ssl/certs/ca-certificates.crt',
        '/etc/pki/tls/certs/ca-bundle.crt',
        '/etc/ssl/cert.pem',
    ] as $caFile) {
        if ($caFile !== '' && is_file($caFile) && is_readable($caFile)) {
            $setEnvironment('MYSQL_ATTR_SSL_CA', $caFile);
            break;
        }
    }
}

if (! is_dir('/tmp/gymverse-views')) {
    mkdir('/tmp/gymverse-views', 0775, true);
}

// Vercel terminates HTTPS before forwarding the request to PHP.
$_SERVER['HTTPS'] = 'on';

require __DIR__.'/../public/index.php';
