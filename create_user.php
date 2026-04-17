<?php

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

$user = User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => bcrypt('password123'),
]);

echo 'User created: '.$user->email."\n";
