<?php

namespace App\Services;

use App\Models\Response;
use Illuminate\Database\Eloquent\Collection;

class SurveyResponseService
{
    public function getAll(): Collection
    {
        return Response::all();
    }

    public function List(int $surveyId)
    {
        return Response::with(['questions', 'questions.answer'])->where('id', $surveyId)->get();
    }

    public function getById(int $id)
    {
        return Response::where('id', $id)->first();
    }

    public function getByUserId(int $id)
    {
        return Response::with('survey')->get();

        //return Response::where('user_id', $id)->with('survey')->get();
    }

    public function getQuestions(int $id)
    {
/*
        return Response::with('question', 'question.answer')
            ->where('id', $id)
            ->get();
*/
    }
}