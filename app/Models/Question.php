<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    protected $hidden = ['id', 'survey_id', 'created_at', 'updated_at'];

    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }

    public function answer():  HasMany
    {
        return $this->hasMany(Answer::class);
    }

}
