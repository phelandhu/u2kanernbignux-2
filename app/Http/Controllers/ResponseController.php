<?php

namespace App\Http\Controllers;

use App\Models\Response;
use App\Models\Survey;
use App\Services\SurveyResponseService;
use App\Services\SurveyService;
use Illuminate\Http\Request;

class ResponseController extends Controller
{
    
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
        if($surveyResponse != null) {
            // now check to see if the user has access to the respnose
            $user = auth()->user();
            $user_id = $user->id;

            if($user->id === $surveyResponse['user_id']) {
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
                
                switch($evaluation[0]) {
                    case 'D':
                        $testResult = "Well, it appears that you have probably done more than your share of adventuring, and there's not much more we can add to your training. In fact, if you have some free time, we'd like you to join our teaching staff. Sure, others may call you a bloodthirsty maniac, but hey, who cares? We'll give you a portable hole full of beer and a major land war. Where can you beat that? You're darn right.";
                        break;
                    case 'C':
                        $testResult = "My, my. We are having a rough day, aren't we? This exam was probably tiring, but take a few minutes to rest and relax. When you're feeling better, take out all of your money and mail it to us, right away. That's right: every copper piece.  Good, good. We're proud of you.";
                        break;
                    case 'B':
                        $testResult = "You're probably referred to as `dependable`, `practical`, `an OK guy`, etc. There is not much wrong with you, and you should do well in the adventuring life. We recommend that you take our accelerated S.P.U.D. program.";
                        break;
                    default:
                        $testResult = "You're perhaps a little too civilized for most adventuring groups, but not beyond hope. You are certainly in need of personality development before being considered ready for any serious under-taking. Practice going without bathing for short periods of time, grimacing in a mirror, and not fainting at the sight of blood.";
                        break;
                }
    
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
        } else {
            return redirect('/dashboard');
        }
    }
}
