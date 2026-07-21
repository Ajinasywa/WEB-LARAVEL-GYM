<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trainer extends Model
{
    protected $fillable = [
        'name',
        'specialization',
        'experience',
        'photo'
    ];

    public function schedules()
    {
        return $this->hasMany(ClassSchedule::class);
    }
} 