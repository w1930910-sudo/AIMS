<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('Admin@123'), // Make sure to hash the password
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Setting::create([
            'option_key' => 'client_id',
            'option_value' => 'client_id',
        ]);
        Setting::create([
            'option_key' => 'client_secret',
            'option_value' => 'client_secret',
        ]);
        Setting::create([
            'option_key' => 'refresh_token',
            'option_value' => 'refresh_token',
        ]);
        Setting::create([
            'option_key' => 'seller_id',
            'option_value' => 'seller_id',
        ]);
        Setting::create([
            'option_key' => 'low_stock_alert_limit',
            'option_value' => '5',
        ]);
    }
}
