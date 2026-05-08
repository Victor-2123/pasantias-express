<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestResult extends Model
{
    protected $table = 'test_results';

    protected $fillable = [
        'user_id',
        'category_winner',
        'score_breakdown',
        'selected_question_ids',
        'answers',
        'completed',
    ];

    protected $casts = [
        'score_breakdown'       => 'array',
        'selected_question_ids' => 'array',
        'answers'               => 'array',
        'completed'             => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
