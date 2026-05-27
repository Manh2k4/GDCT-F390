<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $roles = [
            [
                'role_name' => 'ADMIN', // code
                'display_name' => 'Chỉ huy hệ thống', // tên hiển thị
                'permissions' => ['all'],
            ],
            [
                'role_name' => 'CANBO',
                'display_name' => 'Cán bộ chỉ huy',
                'permissions' => ['manage_lessons', 'manage_users'],
            ],
            [
                'role_name' => 'CHIEN_SI',
                'display_name' => 'Chiến sĩ',
                'permissions' => ['view_lessons'],
            ],
        ];

        foreach ($roles as $role) {
            \App\Models\Role::firstOrCreate(
                ['role_name' => $role['role_name']],
                [
                    'display_name' => $role['display_name'],
                    'permissions' => $role['permissions'],
                ]
            );
        }
    }
}
