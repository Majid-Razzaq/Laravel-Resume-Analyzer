<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    protected $fillable = [
        'user_id',
        'resume',
        'ats_score',
        'skills',
        'resume_text'
    ];
}
