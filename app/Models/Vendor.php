<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'vendor_code',
        'name',
        'category',
        'contact_person',
        'phone',
        'email',
        'address',
        'description',
        'status',
    ];
}
