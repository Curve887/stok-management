<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@stok.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'staff@stok.test'],
            [
                'name' => 'Staff Gudang',
                'password' => Hash::make('password'),
                'role' => UserRole::Staff,
            ]
        );

        $supplier = Supplier::query()->firstOrCreate(
            ['supplier_name' => 'Supplier Utama'],
            [
                'phone' => '081234567890',
                'email' => 'supplier@example.com',
                'address' => 'Jakarta',
            ]
        );

        Item::query()->firstOrCreate(
            ['part_code' => 'PART-001'],
            [
                'item_name' => 'Baut M8',
                'description' => 'Baut stainless M8',
                'uom' => 'pcs',
                'minimum_stock' => 50,
                'current_stock' => 100,
                'location' => 'Rak A1',
            ]
        );

        Item::query()->firstOrCreate(
            ['part_code' => 'PART-002'],
            [
                'item_name' => 'Mur M8',
                'description' => 'Mur stainless M8',
                'uom' => 'pcs',
                'minimum_stock' => 50,
                'current_stock' => 20,
                'location' => 'Rak A2',
            ]
        );

        unset($supplier);
    }
}
