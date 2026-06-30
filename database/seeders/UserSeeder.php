<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed admin user
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'user_catalogue_id' => 1,
                'publish' => 2,
            ]
        );

        // Assign all permissions to user catalogue 1 (Quản trị viên)
        $permissionIds = \Illuminate\Support\Facades\DB::table('permissions')->pluck('id');
        $pivotData = $permissionIds->map(function ($permissionId) {
            return [
                'user_catalogue_id' => 1,
                'permission_id' => $permissionId,
            ];
        })->toArray();

        // Clear existing and re-insert to avoid duplicate keys
        \Illuminate\Support\Facades\DB::table('user_catalogue_permission')->where('user_catalogue_id', 1)->delete();
        \Illuminate\Support\Facades\DB::table('user_catalogue_permission')->insert($pivotData);
    }
}
