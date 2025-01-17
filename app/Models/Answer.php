<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $hidden = ['created_at', 'updated_at', 'id', 'question_id'];

    public function survey(): BelongsTo
    {
        return $this->belongsTo(Survey::class);
    }
}
