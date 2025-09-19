<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $adminRole = Role::create([
            'name' => 'admin'
        ]);

        $user = User::create([
            'name' => 'Team Admin Lovio',
            'email' => 'teamlovio@gmail.com',
            'password' => 'passwords',
        ]);

        $user->assignRole($adminRole);
    }
}
