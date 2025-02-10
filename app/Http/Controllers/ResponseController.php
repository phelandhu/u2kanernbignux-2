<?php

namespace App\Http\Controllers;

use App\Models\Response;
use App\Models\Survey;
use App\Services\SurveyResponseService;
use App\Services\SurveyService;
use App\Traits\Common;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ResponseController extends Controller
{
    use Common;
    public function __construct(SurveyResponseService $surveyResponseService, SurveyService $surveyService)
    {
        $this->surveyResponseService = $surveyResponseService;
        $this->surveyService = $surveyService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Response $surveyResponse)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Response $surveyResponse)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Response $response)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Response $response)
    {
        //
    }

    private function endKey($array){
        end($array);
        return key($array);
    }

    public function showResult($surveyResponse_id)
    {
        $surveyResponse = $this->surveyResponseService->getById($surveyResponse_id);
        if (! Gate::allows('view-response', $surveyResponse)) {
            abort(403);
        }

        $surveyResponse = $this->surveyResponseService->getById($surveyResponse_id);
        if($surveyResponse != null) {
            $survey_id = $surveyResponse['survey_id'];
            $survey = $this->surveyService->getQuestions($survey_id);
            
            $surveyResponseArray = json_decode($surveyResponse["response"], true);

            $temp = end($surveyResponseArray);

            $answerArray[key($surveyResponseArray)] = $temp;

            for ($i = 0; $i < 3; $i++) {
                $temp = prev($surveyResponseArray);
                $answerArray[key($surveyResponseArray)] = $temp;
            }

            $testResult = '';
            $evaluation = array_keys($answerArray, max($answerArray));

            if(count($evaluation) > 1) {
                $temp = $evaluation[rand(0, 1)];
                $evaluation[0] = $temp;
            }

            $testResult = $this->evaluateResult($evaluation[0]);

            // This will be for when I add the second test in, S.T.E.A.L.
            if($survey_id==1) {
                $view = 'spud_result';
            } else {

            }
            
            return view($view, [
                'survey' => $survey,
                'surveyResponse' => $surveyResponseArray,
                'testResult' => $testResult
            ]);
        } else {
            return redirect('/dashboard');
        }
    }
}
