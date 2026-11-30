<?php

if (PHP_SAPI === 'cli-server') {
    if (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') {
        $_SERVER['HTTPS'] = 'on';
        $_SERVER['SERVER_PORT'] = '443';
    }

    $visitorIp = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? '';
    if (filter_var($visitorIp, FILTER_VALIDATE_IP)) {
        $_SERVER['REMOTE_ADDR'] = $visitorIp;
    }

    return require __DIR__.'/../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php';
}

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$demo = App\Models\User::where('email', 'admin@kahoot.local')->first();
if ($demo && Illuminate\Support\Facades\Hash::check('DemoAdmin2026!', $demo->password)) {
    fwrite(STDERR, "Cambia la contrasena del administrador de demostracion antes de compartir.\n");
    exit(1);
}
