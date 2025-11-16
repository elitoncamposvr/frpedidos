<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{

    public function run(): void
    {
        User::create([
            'name' => 'Gerente',
            'email' => 'manager@rotea.com.br',
            'role' => Role::MANAGER->value,
            'password' => Hash::make('12345678'),
        ]);

        User::create([
            'name' => 'Estoquista',
            'email' => 'stockist@rotea.com.br',
            'role' => Role::STOCKIST->value,
            'password' => Hash::make('12345678'),
        ]);

        User::create([
            'name' => 'Vendedor',
            'email' => 'seller@rotea.com.br',
            'role' => Role::SELLER->value,
            'password' => Hash::make('12345678'),
        ]);
    }
}
