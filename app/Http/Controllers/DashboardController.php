<?php

namespace App\Http\Controllers;

use App\Services\SurveyResponseService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function __construct(SurveyResponseService $surveyResponseService)
    {
        $this->surveyResponseService = $surveyResponseService;
    }

    public function show()
    {
        $user_id = 1;
        $surveys = $this->surveyResponseService->getByUserId($user_id);
    //    dd($surveys[0]);
        return view('dashboard', [
            'surveys' => $surveys,
        ]);
    }
}
