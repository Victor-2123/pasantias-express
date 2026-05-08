<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'challenge_title',
        'challenge_area',
        'challenge_difficulty',
        'file_path',
        'file_name',
        'status',
        'score',
        'feedback',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function threads()
    {
        return $this->hasMany(DiscussionThread::class)->orderBy('created_at', 'asc');
    }

    public function messages()
    {
        return $this->hasMany(SubmissionMessage::class)->orderBy('created_at', 'asc');
    }
}
