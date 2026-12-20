<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "users=" . DB::table('users')->count() . PHP_EOL;
foreach (DB::table('users')->take(8)->get() as $u) {
    echo $u->id . ' | ' . ($u->email ?? '') . ' | ' . ($u->name ?? '') . ' | ' . ($u->created_at ?? '') . PHP_EOL;
}
