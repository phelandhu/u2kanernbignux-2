<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $survey = User::create([
            'name' => 'Michael Browne',
            'email' => 'phelandhu@gmail.com',
            'password' => '$2y$12$twFmxhm0/4Ptjy0NmXgoKe1ucg5BXG3fAdBHUS.kCzBthLfnG5PmS'
        ]);
    }
}
