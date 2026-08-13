<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'event_code',
        'name',
        'event_type',
        'description',

        // Event schedule
        'event_date',
        'start_date',
        'end_date',
        'number_of_days',
        'start_time',
        'end_time',

        // Guest information
        'guest_count',

        // Event status
        'status',

        // Additional information
        'special_requirements',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'event_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',

        'number_of_days' => 'integer',
        'guest_count' => 'integer',
    ];
}