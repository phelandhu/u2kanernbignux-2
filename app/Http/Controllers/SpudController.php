<?php

namespace App\Http\Controllers;

use App\Models\Response;
use App\Services\SurveyService;
use App\Traits\Common;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SpudController extends Controller
{
    use Common;
    public function __construct(SurveyService $surveyService)
    {
        $this->surveyService = $surveyService;
    }
    
    public function show(): View
    {
        $id = 1;
        $survey = $this->surveyService->getQuestions($id);
        return view('spud', [
            'survey' => $survey
        ]);
    }

    public function create(Request $request)
    {
        $responseArray = array();
        $answerArray = array( "A" => 0, "B" => 0, "C" => 0, "D" => 0);
        foreach(request()->all() as $key => $response) {
            if(substr($key, 0, 6) == "answer") {
                $responseArray[$key] = $response;
                $answerArray[$response]++;
            }
        }

        $surveyResponseArray = array_merge($responseArray,$answerArray);
        $responseJSON = json_encode($surveyResponseArray, JSON_FORCE_OBJECT);

        Response::create([
            'user_id' => $request->user_id,
            'survey_id' => $request->survey_id,
            'response' => $responseJSON,
        ]);

        $testResult = '';
        
        $evaluation = array_keys($answerArray, max($answerArray));
        if(count($evaluation) > 1) {
            $temp = $evaluation[rand(0, 1)];
            $evaluation[0] = $temp;
        }
        
        $testResult = $this->evaluateResult($evaluation[0]);

        $id = 1;
        $survey = $this->surveyService->getQuestions($id);
        return view('spud_result', [
            'survey' => $survey,
            'results' => $responseJSON,
            'surveyResponse' => $surveyResponseArray,
            'answerGroup' => $answerArray,
            'testResult' => $testResult
        ]);
    }
}
