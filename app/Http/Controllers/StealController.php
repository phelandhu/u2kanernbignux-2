<?php

namespace App\Http\Controllers;

use App\Models\Response;
use App\Services\SurveyService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StealController extends Controller
{
    public function __construct(SurveyService $surveyService)
    {
        $this->surveyService = $surveyService;
    }
    
    public function show(): View
    {
        $id = 1;
        //$survey = $this->surveyService->getQuestions($id);
        $survey = '';
        return view('steal', [
            'survey' => $survey
        ]);
    }

    public function create(Request $request)
    {
        $responseArray = array(); 
        foreach(request()->all() as $key => $response) {
            if(substr($key, 0, 6) == "answer") {
                $responseArray[$key] = $response;
            }
        }

        $responseJSON = json_encode($responseArray, JSON_FORCE_OBJECT);

        Response::create([
            'user_id' => $request->user_id,
            'survey_id' => $request->survey_id,
            'response' => $responseJSON,
        ]);

        $id = 1;
        $survey = $this->surveyService->getQuestions($id);
        return view('giant_result', [
            'survey' => $survey,
            'results' => $responseJSON
        ]);
    }
}
