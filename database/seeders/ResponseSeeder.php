<?php

namespace Database\Seeders;

use App\Models\Response;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ResponseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $response = Response::create([
            'user_id' => 1,
            'survey_id' => 1,
            'response' => '{"answer1":"D","answer2":"D","answer3":"D","answer4":"D","answer5":"D","answer6":"D","answer7":"D","answer8":"D","answer9":"D","answer10":"D","answer11":"D","answer12":"D","answer13":"D","answer14":"D","answer15":"D","answer16":"D","answer17":"D","answer18":"D","answer19":"D","answer20":"D","answer21":"D","answer22":"D","answer23":"D","answer24":"D","answer25":"D","answer26":"D","answer27":"D","answer28":"D","answer29":"D","answer30":"D","answer31":"D","answer32":"D","answer33":"D","answer34":"D","answer35":"D","answer36":"D","answer37":"D","answer38":"D","answer39":"D","answer40":"D","answer41":"D","answer42":"D","answer43":"D","answer44":"D","answer45":"D","answer46":"D","answer47":"D","answer48":"D","answer49":"D","answer50":"D","A":0,"B":0,"C":0,"D":50}'
        ]);
    }
}
