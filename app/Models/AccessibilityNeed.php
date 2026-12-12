<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessibilityNeed extends Model
{
    protected $fillable = [
        'candidate_profile_id',
        'need',
    ];

    public function candidateProfile()
    {
        return $this->belongsTo(CandidateProfile::class);
    }
}