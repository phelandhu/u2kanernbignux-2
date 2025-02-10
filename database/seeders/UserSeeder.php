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
        $user = User::create([
            'name' => 'Mike Browne',
            'email' => 'phelandhu@gmail.com',
            'password' => '$2y$12$twFmxhm0/4Ptjy0NmXgoKe1ucg5BXG3fAdBHUS.kCzBthLfnG5PmS'
        ]);
        $user = User::create([
            'name' => 'Michael Browne',
            'email' => 'mikebrowne2050@gmail.com',
            'password' => '$2y$12$twFmxhm0/4Ptjy0NmXgoKe1ucg5BXG3fAdBHUS.kCzBthLfnG5PmS'
        ]);
        $user = User::create([
            'name' => 'Cloud Mode',
            'email' => 'cloudmode1234@gmail.com',
            'password' => '$2y$12$twFmxhm0/4Ptjy0NmXgoKe1ucg5BXG3fAdBHUS.kCzBthLfnG5PmS'
        ]);
        $user = User::create([
            'name' => 'Show Off User',
            'email' => 'showoffuser@gmail.com',
            'password' => '$2y$12$mY8RHdeDsIeuT.4Xo56n5O08SGxVhwiZYthZvlPjWJkRnBw23.UmG'
        ]);
        $user = User::create([
            'name' => 'Show Off User Admin',
            'email' => 'showoffuseradmin@gmail.com',
            'password' => '$2y$12$mY8RHdeDsIeuT.4Xo56n5O08SGxVhwiZYthZvlPjWJkRnBw23.UmG'
        ]);
        $user = User::create([
            'name' => 'Show Off Admin',
            'email' => 'showoffadmin@gmail.com',
            'password' => '$2y$12$mY8RHdeDsIeuT.4Xo56n5O08SGxVhwiZYthZvlPjWJkRnBw23.UmG'
        ]);
    }
}
