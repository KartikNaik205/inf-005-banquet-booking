<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'booking_code',
        'customer_id',
        'hall_id',
        'event_name',
        'event_type',
        'start_date',
        'end_date',
        'number_of_days',
        'start_time',
        'end_time',
        'guest_count',
        'price_per_day',
        'additional_charges',
        'discount',
        'total_amount',
        'status',
        'payment_status',
        'special_requirements',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'number_of_days' => 'integer',
        'guest_count' => 'integer',
        'price_per_day' => 'decimal:2',
        'additional_charges' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    /**
     * Get the customer associated with the booking.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the hall associated with the booking.
     */
    public function hall(): BelongsTo
    {
        return $this->belongsTo(Hall::class);
    }
}