<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@restaurant.com',
        ]);

        User::factory()->create([
            'name' => 'Staff User',
            'email' => 'staff@restaurant.com',
        ]);

        $now = now();
        $menuData = [
            ['item_name' => 'Ugali & Fish', 'price' => 3500, 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Chapati & Beans', 'price' => 2000, 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Nyama Choma', 'price' => 8000, 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Pilau Rice', 'price' => 3000, 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'French Fries', 'price' => 2500, 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Soda', 'price' => 1000, 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Water (1L)', 'price' => 800, 'created_at' => $now, 'updated_at' => $now],
            ['item_name' => 'Samosa (3pcs)', 'price' => 1500, 'created_at' => $now, 'updated_at' => $now],
        ];
        MenuItem::insert($menuData);

        $custData = [
            ['name' => 'Jean Pierre', 'phone' => '0788123456', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Alice Mukamana', 'phone' => '0788234567', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'David Habimana', 'phone' => '0788345678', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Grace Uwimana', 'phone' => '0788456789', 'created_at' => $now, 'updated_at' => $now],
        ];
        Customer::insert($custData);
    }
}
