<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ── 1. Buat Permissions ──────────────────────────────────────
        $permissions = [
            'electronics.viewAny',   // lihat list
            'electronics.view',      // lihat detail
            'electronics.create',    // tambah barang
            'electronics.update',    // edit semua field
            'electronics.updateStok', // edit stok saja (Staff)
            'electronics.delete',    // hapus barang
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // ── 2. Buat Role Manager ─────────────────────────────────────
        $manager = Role::firstOrCreate(['name' => 'Manager']);
        $manager->syncPermissions([
            'electronics.viewAny',
            'electronics.view',
            'electronics.create',
            'electronics.update',
            'electronics.updateStok',
            'electronics.delete',
        ]);

        // ── 3. Buat Role Staff ───────────────────────────────────────
        $staff = Role::firstOrCreate(['name' => 'Staff']);
        $staff->syncPermissions([
            'electronics.viewAny',
            'electronics.view',
            'electronics.updateStok', // Staff hanya boleh ubah stok
        ]);

        // ── 4. Buat User Manager ─────────────────────────────────────
        $managerUser = User::firstOrCreate(
            ['email' => 'manager@electronics.com'],
            [
                'name'     => 'Manager Admin',
                'password' => Hash::make('password'),
            ]
        );
        $managerUser->assignRole('Manager');

        // ── 5. Buat User Staff ───────────────────────────────────────
        $staffUser = User::firstOrCreate(
            ['email' => 'staff@electronics.com'],
            [
                'name'     => 'Staff User',
                'password' => Hash::make('password'),
            ]
        );
        $staffUser->assignRole('Staff');

        $this->command->info('Roles, Permissions, dan Users berhasil dibuat!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Manager', 'manager@electronics.com', 'password'],
                ['Staff',   'staff@electronics.com',   'password'],
            ]
        );
    }
}