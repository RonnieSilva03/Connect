<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateProfile extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'education',
        'area',
        'skills',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function accessibilityNeeds()
    {
        return $this->hasMany(AccessibilityNeed::class);
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}