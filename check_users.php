<?php
require __DIR__ . '/vendor/autoload.php';
$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$users = App\Models\User::all();
echo "Total users: " . $users->count() . "\n";
foreach ($users as $u) {
    echo "{$u->id} | {$u->username} | {$u->email} | " . (Hash::check('password', $u->password) ? 'pass=OK' : 'pass=WRONG') . "\n";
}
