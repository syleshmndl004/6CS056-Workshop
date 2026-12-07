<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $owner = User::query()
            ->where('email', 'test@example.com')
            ->firstOrFail();

        Course::factory()
            ->count(8)
            ->for($owner)
            ->create();
    }
}
