<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassSchedule extends Model
{
    protected $fillable = [
        'class_name',
        'trainer_id',
        'day',
        'time',
        'capacity'
    ];

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function bookings()
    {
        return $this->hasMany(\App\Models\ClassBooking::class, 'schedule_id');
    }

    public function getBookedCountAttribute()
    {
        return $this->bookings()->where('status', 'confirmed')->count();
    }
} 