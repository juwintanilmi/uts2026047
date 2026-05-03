<?php

namespace Database\Seeders;

use App\Models\Electronic;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleAndUserSeeder::class,
        ]);

        Electronic::factory(100)->create();
    }
}