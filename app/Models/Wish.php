<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wish extends Model
{
    protected $fillable = [
        'name',
        'email',
        'message',
        'attendance',
        'is_approved',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'attendance' => 'boolean',
    ];

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeAttending($query)
    {
        return $query->where('attendance', true);
    }

    public function scopeNotAttending($query)
    {
        return $query->where('attendance', false);
    }
}
