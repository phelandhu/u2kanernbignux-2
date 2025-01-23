<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Question;
use App\Models\Survey;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SurveySeeder extends Seeder
{
    private $jsonError;
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $survey = Survey::create([
            'name' => 'S.P.U.D.'
        ]);

        $survey_id = $survey->id;
        
        $path = public_path("Spud.json");
        $surveyObject = $this->readSurveyFromFile($path);
        if(is_null($surveyObject)) {
            // get the error and write it to log, later
        } else {
            $this->processSurvey($surveyObject, $survey_id);
        }
        
        // creating miscellaneous data
        $survey = Survey::create([
            'name' => 'S.T.E.A.L.'
        ]);

        $survey_id = $survey->id;

        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 1,
            'question' => "You’ve just arrived in a new town. You immediately:"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "sigh in relief."
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => "strip off all clothes."
        ]);

        $survey = Survey::create([
            'name' => 'TestSurvey1'
        ]);

        $survey_id = $survey->id;

        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 1,
            'question' => "You’ve just arrived in a new town. You immediately:"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "sigh in relief."
        ]);

        $survey = Survey::create([
            'name' => 'TestSurvey2'
        ]);

        $survey_id = $survey->id;

        $question = Question::create([
            'survey_id' => $survey_id,
            'question_number' => 1,
            'question' => "You’ve just arrived in a new town. You immediately:"
        ]);
        $question_id = $question->id;
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => "sigh in relief."
        ]);

    }

    private function processSurvey($surveyObject, int $survey_id)
    {
        $questionArray = $surveyObject->questions;
        foreach($questionArray as $question) {
            $this->processQuestion($question, $survey_id);
        }
    }

    private function processQuestion($questionData, $survey_id)
    {
        $questionRes = Question::create([
            'survey_id' => $survey_id,
            'question_number' => $questionData->id,
            'question' => $questionData->question
        ]);

        $this->processAnswer($questionData->answers, $questionRes->id);
    }

    private function processAnswer($answerData, $question_id)
    {
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'A',
            'answer' => $answerData->A
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'B',
            'answer' => $answerData->B
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'C',
            'answer' => $answerData->C
        ]);
        Answer::create ([
            'question_id' => $question_id,
            'placement' => 'D',
            'answer' => $answerData->D
        ]);
    }

    private function readSurveyFromFile(string $path) 
    {
        $surveyObject = json_decode(file_get_contents($path));
        $result = null;
        if(is_null($surveyObject)) {
            $result = '';
            switch (json_last_error()) {
                case JSON_ERROR_NONE:
                    $result = ' - No errors';
                break;
                case JSON_ERROR_DEPTH:
                    $result = ' - Maximum stack depth exceeded';
                break;
                case JSON_ERROR_STATE_MISMATCH:
                    $result = ' - Underflow or the modes mismatch';
                break;
                case JSON_ERROR_CTRL_CHAR:
                    $result = ' - Unexpected control character found';
                break;
                case JSON_ERROR_SYNTAX:
                    $result = ' - Syntax error, malformed JSON';
                break;
                case JSON_ERROR_UTF8:
                    $result = ' - Malformed UTF-8 characters, possibly incorrectly encoded';
                break;
                default:
                    $result = ' - Unknown error';
                break;
            }
        }
        if(is_null($result)) {
            return $surveyObject;
        } else {
            $this->jsonError = $result;
            return null;
        }
    }
}
