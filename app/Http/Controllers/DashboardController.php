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
        $user = auth()->user();
    //    dd($user);
        $user_id = $user->id;
        $surveys = $this->surveyResponseService->getByUserId($user_id);
//        dd($surveys);
        return view('dashboard', [
            'surveys' => $surveys,
        ]);
    }
}
