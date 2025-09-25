<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\User;
use App\Profile;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create test user
        $user = User::create([
            'name' => 'Pix Test User',
            'username' => 'pixtest',
            'email' => 'Pix@voxin.com',
            'password' => Hash::make('MMllpp0099'),
            'email_verified_at' => now(),
            'is_admin' => false,
            'status' => 'active',
        ]);

        // Create profile for the user
        Profile::create([
            'user_id' => $user->id,
            'username' => $user->username,
            'name' => $user->name,
            'bio' => 'Test user for Pix application',
            'website' => null,
            'is_private' => false,
            'status' => 'active',
        ]);

        $this->command->info('Test user created successfully!');
        $this->command->info('Email: Pix@voxin.com');
        $this->command->info('Password: MMllpp0099');
    }
}