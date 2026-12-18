<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            WaterSourceSeeder::class,
        ]);

        User::updateOrCreate(
            ['email' => 'operator@petajene.id'],
            [
                'name'     => 'Operator Desa Ampekale',
                'password' => Hash::make('admineve123'),
                'role'     => 'admin',
            ]
        );
    }
}
