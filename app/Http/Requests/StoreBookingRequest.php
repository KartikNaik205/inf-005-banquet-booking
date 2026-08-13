<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | Relationships
            |--------------------------------------------------------------------------
            */

            'customer_id' => [
                'required',
                'exists:customers,id',
            ],

            'hall_id' => [
                'required',
                'exists:halls,id',
            ],

            /*
            |--------------------------------------------------------------------------
            | Event Information
            |--------------------------------------------------------------------------
            */

            'event_name' => [
                'required',
                'string',
                'max:255',
            ],

            'event_type' => [
                'nullable',
                'string',
                'max:100',
            ],

            /*
            |--------------------------------------------------------------------------
            | Event Schedule
            |--------------------------------------------------------------------------
            |
            | start_date = first day of the event
            | end_date   = last day of the event
            | number_of_days = inclusive duration
            |
            | Examples:
            |
            | 15 Aug → 15 Aug = 1 day
            | 15 Aug → 16 Aug = 2 days
            | 15 Aug → 17 Aug = 3 days
            |
            | The create form uses JavaScript to keep these values
            | synchronized for the user.
            |
            | The BookingController performs the final server-side
            | calculation before saving.
            |
            |--------------------------------------------------------------------------
            */

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],

            'number_of_days' => [
                'required',
                'integer',
                'min:1',
            ],

            'start_time' => [
                'nullable',
                'date_format:H:i',
            ],

            'end_time' => [
                'nullable',
                'date_format:H:i',
                'after:start_time',
            ],

            /*
            |--------------------------------------------------------------------------
            | Guest & Pricing Information
            |--------------------------------------------------------------------------
            */

            'guest_count' => [
                'required',
                'integer',
                'min:1',
            ],

            'price_per_day' => [
                'required',
                'numeric',
                'min:0',
            ],

            'additional_charges' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'discount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            /*
            |--------------------------------------------------------------------------
            | Total Amount
            |--------------------------------------------------------------------------
            |
            | total_amount is NOT accepted from the browser.
            |
            | BookingController calculates it server-side:
            |
            | price_per_day × number_of_days
            | + additional_charges
            | - discount
            |
            |--------------------------------------------------------------------------
            */

            /*
            |--------------------------------------------------------------------------
            | Booking Status
            |--------------------------------------------------------------------------
            */

            'status' => [
                'required',
                'in:enquiry,pending,confirmed,completed,cancelled',
            ],

            /*
            |--------------------------------------------------------------------------
            | Payment Status
            |--------------------------------------------------------------------------
            */

            'payment_status' => [
                'required',
                'in:unpaid,partial,paid,refunded',
            ],

            /*
            |--------------------------------------------------------------------------
            | Additional Information
            |--------------------------------------------------------------------------
            */

            'special_requirements' => [
                'nullable',
                'string',
            ],

            'notes' => [
                'nullable',
                'string',
            ],
        ];
    }
}
