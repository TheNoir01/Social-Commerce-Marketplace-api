<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@local.test'],
            [
                'name' => 'Admin Local',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'seller@local.test'],
            [
                'name' => 'Seller Local',
                'password' => Hash::make('password123'),
                'role' => 'seller',
            ]
        );

        User::updateOrCreate(
            ['email' => 'buyer@local.test'],
            [
                'name' => 'Buyer Local',
                'password' => Hash::make('password123'),
                'role' => 'buyer',
            ]
        );

        Voucher::updateOrCreate(
            ['code' => 'WELCOME10'],
            [
                'name' => 'Welcome 10%',
                'type' => 'percent',
                'value' => 10,
                'min_order_amount' => 50000,
                'max_discount_amount' => 20000,
                'usage_limit' => 100,
                'used_count' => 0,
                'is_active' => true,
            ]
        );

        Voucher::updateOrCreate(
            ['code' => 'FLAT5000'],
            [
                'name' => 'Flat Discount 5000',
                'type' => 'fixed',
                'value' => 5000,
                'min_order_amount' => 25000,
                'max_discount_amount' => null,
                'usage_limit' => 100,
                'used_count' => 0,
                'is_active' => true,
            ]
        );
    }
}
