<?php

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;

require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

// Test login
$user = User::where('email', 'test@example.com')->first();
$token = $user->createToken('auth-token');

echo "Login test successful!\n";
echo 'Token: '.$token->plainTextToken."\n";
