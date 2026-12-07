<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@example.com']);
        $admin->forceFill([
            'name' => 'Admin',
            'password' => Hash::make('Admin@123'),
            'role' => 'admin',
        ])->save();

        Course::query()
            ->whereNull('user_id')
            ->update(['user_id' => $admin->id]);
    }
}
