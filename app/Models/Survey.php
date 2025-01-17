<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;



class Survey extends Model
{
    use HasFactory;

    protected $hidden = ['created_at', 'updated_at'];

    public function question():  HasMany
    {
        /*
        use App\Models\Question;
        return $this->hasMany(Question::class);
        */

        return $this->hasMany('App\Models\Question');
    }

    public function surveyResponse(): HasMany
    {
        
        /*
        use App\Models\SurveyResponse;
        return $this->hasMany(SurveyResponse::class);
        */

        return $this->hasMany('App\Models\SurveyResponse');
    }
}
