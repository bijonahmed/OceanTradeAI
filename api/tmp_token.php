<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::where('status', 1)->orderBy('id')->first();

if (!$user) {
    echo "NO_ACTIVE_USER";
    exit;
}

echo auth('api')->login($user);
