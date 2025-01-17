<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Response extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'survey_id', 'response'];

    public function survey(): BelongsTo
    {
        return $this->belongsTo('App\Models\Survey');
    }

}
