<?php

namespace App\Http\Controllers;

use App\Models\Response;
use App\Services\SurveyService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GiantController extends Controller
{
    public function __construct(SurveyService $surveyService)
    {
        $this->surveyService = $surveyService;
    }
    
    public function show(): View
    {
        $id = 1;
        $survey = $this->surveyService->getQuestions($id);
        return view('giant', [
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

        $id = 1;
        $survey = $this->surveyService->getQuestions($id);
        return view('giant_result', [
            'survey' => $survey,
            'results' => $responseJSON,
            'surveyResponse' => $surveyResponseArray,
            'answerGroup' => $answerArray,
            'testResult' => $testResult
        ]);
    }
}
