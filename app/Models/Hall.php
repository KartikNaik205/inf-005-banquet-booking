<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hall extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'hall_code',
        'name',
        'description',
        'capacity',
        'area',
        'floor',
        'hall_type',
        'price_per_day',
        'status',
        'amenities',
        'address',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'capacity' => 'integer',
        'area' => 'decimal:2',
        'price_per_day' => 'decimal:2',
    ];
}
