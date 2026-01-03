<?php

namespace Database\Seeders;
use App\Models\AdminUser;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        AdminUser::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@example.com',
            'contact_no' => '9876543210',
            'password' => 'admin@123',  // Will be hashed automatically
            'role' => 'super_admin',
            'plan' => 'free', // Not applicable for super_admin
            'created_at' => now(),
        ]);
        // Create Admin
        AdminUser::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'contact_no' => '9876543211',
            'password' => 'admin@123',  // Will be hashed automatically
            'role' => 'admin',
            'plan' => 'free',
            'created_by' => 1, // Created by super admin
            'created_at' => now(),
        ]);
          \App\Models\AdminUser::factory(8)->create();
    }
}
