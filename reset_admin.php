<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Reset admin password
$admin = App\Models\User::where('email', 'admin@nutrisiku.com')->first();
if ($admin) {
    $admin->password = bcrypt('admin123');
    $admin->save();
    echo "Admin password reset to: admin123\n";
    echo "Admin email: " . $admin->email . "\n";
    echo "Admin role: " . $admin->role . "\n";
} else {
    echo "Admin user not found\n";
}

// Create test user if doesn't exist
$testUser = App\Models\User::where('email', 'test@test.com')->first();
if (!$testUser) {
    App\Models\User::create([
        'name' => 'Test User',
        'email' => 'test@test.com',
        'password' => bcrypt('password'),
        'role' => 'user',
        'rank' => 'Bronze',
        'points' => 100,
        'email_verified_at' => now()
    ]);
    echo "Test user created with email: test@test.com and password: password\n";
} else {
    $testUser->password = bcrypt('password');
    $testUser->save();
    echo "Test user password reset to: password\n";
}

echo "\nLogin credentials:\n";
echo "Admin: admin@nutrisiku.com / admin123\n";
echo "User: test@test.com / password\n";
