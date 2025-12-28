<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $user = User::create([
            'name' => 'Paramadina Mulya',
            'email' => 'paramadinamulya13@gmail.com',
            'password' => bcrypt('madin1326'),
        ]);

        $role = Role::find(1);
        $user->assignRole($role);
    }
}
