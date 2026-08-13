<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Hall;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings.
     */
    public function index(): View
    {
        $bookings = Booking::with(['customer', 'hall'])
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new booking.
     */
    public function create(): View
    {
        $customers = Customer::orderBy('name')->get();

        $halls = Hall::where('status', 'available')
            ->orderBy('name')
            ->get();

        return view('bookings.create', compact('customers', 'halls'));
    }

    /**
     * Store a newly created booking.
     */
    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Generate Booking Code
        |--------------------------------------------------------------------------
        */

        $validated['booking_code'] = $this->generateBookingCode();

        /*
        |--------------------------------------------------------------------------
        | Calculate End Date
        |--------------------------------------------------------------------------
        |
        | The booking duration is inclusive.
        |
        | Example:
        |
        | 15 Aug + 1 day = 15 Aug
        | 15 Aug + 2 days = 16 Aug
        | 15 Aug + 3 days = 17 Aug
        |
        | number_of_days is the authoritative duration.
        | end_date is calculated from start_date and number_of_days.
        |
        |--------------------------------------------------------------------------
        */

        $startDate = Carbon::parse($validated['start_date']);

        $numberOfDays = (int) $validated['number_of_days'];

        $validated['end_date'] = $startDate
            ->copy()
            ->addDays($numberOfDays - 1)
            ->format('Y-m-d');

        /*
        |--------------------------------------------------------------------------
        | Optional Financial Fields
        |--------------------------------------------------------------------------
        */

        $validated['additional_charges'] =
            $validated['additional_charges'] ?? 0;

        $validated['discount'] =
            $validated['discount'] ?? 0;

        /*
        |--------------------------------------------------------------------------
        | Server-Side Total Calculation
        |--------------------------------------------------------------------------
        |
        | Never trust the total calculated by JavaScript.
        |
        | Total =
        | price_per_day × number_of_days
        | + additional_charges
        | - discount
        |
        |--------------------------------------------------------------------------
        */

        $validated['total_amount'] = max(
            0,
            (
                (float) $validated['price_per_day']
                * $numberOfDays
            )
            + (float) $validated['additional_charges']
            - (float) $validated['discount']
        );

        /*
        |--------------------------------------------------------------------------
        | Create Booking
        |--------------------------------------------------------------------------
        */

        $booking = Booking::create($validated);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Booking created successfully.');
    }

    /**
     * Display the specified booking.
     */
    public function show(Booking $booking): View
    {
        $booking->load(['customer', 'hall']);

        return view('bookings.show', compact('booking'));
    }

    /**
     * Show the form for editing the specified booking.
     */
    public function edit(Booking $booking): View
    {
        $customers = Customer::orderBy('name')->get();

        /*
        |--------------------------------------------------------------------------
        | Hall Selection
        |--------------------------------------------------------------------------
        |
        | Include the booking's current hall even if its status
        | is no longer "available".
        |
        |--------------------------------------------------------------------------
        */

        $halls = Hall::where('status', 'available')
            ->orWhere('id', $booking->hall_id)
            ->orderBy('name')
            ->get();

        return view(
            'bookings.edit',
            compact('booking', 'customers', 'halls')
        );
    }

    /**
     * Update the specified booking.
     */
    public function update(
        UpdateBookingRequest $request,
        Booking $booking
    ): RedirectResponse {
        $validated = $request->validated();

        /*
        |--------------------------------------------------------------------------
        | Calculate End Date
        |--------------------------------------------------------------------------
        |
        | number_of_days is the authoritative duration.
        |
        | The end date is always calculated from:
        |
        | start_date + number_of_days - 1
        |
        |--------------------------------------------------------------------------
        */

        $startDate = Carbon::parse($validated['start_date']);

        $numberOfDays = (int) $validated['number_of_days'];

        $validated['end_date'] = $startDate
            ->copy()
            ->addDays($numberOfDays - 1)
            ->format('Y-m-d');

        /*
        |--------------------------------------------------------------------------
        | Optional Financial Fields
        |--------------------------------------------------------------------------
        */

        $validated['additional_charges'] =
            $validated['additional_charges'] ?? 0;

        $validated['discount'] =
            $validated['discount'] ?? 0;

        /*
        |--------------------------------------------------------------------------
        | Server-Side Total Calculation
        |--------------------------------------------------------------------------
        |
        | Total =
        | price_per_day × number_of_days
        | + additional_charges
        | - discount
        |
        |--------------------------------------------------------------------------
        */

        $validated['total_amount'] = max(
            0,
            (
                (float) $validated['price_per_day']
                * $numberOfDays
            )
            + (float) $validated['additional_charges']
            - (float) $validated['discount']
        );

        /*
        |--------------------------------------------------------------------------
        | Update Booking
        |--------------------------------------------------------------------------
        */

        $booking->update([
            'customer_id' => $validated['customer_id'],
            'hall_id' => $validated['hall_id'],

            'event_name' => $validated['event_name'],
            'event_type' => $validated['event_type'] ?? null,

            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'number_of_days' => $numberOfDays,

            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,

            'guest_count' => $validated['guest_count'],

            'price_per_day' => $validated['price_per_day'],
            'additional_charges' => $validated['additional_charges'],
            'discount' => $validated['discount'],
            'total_amount' => $validated['total_amount'],

            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],

            'special_requirements' =>
                $validated['special_requirements'] ?? null,

            'notes' =>
                $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Booking updated successfully.');
    }

    /**
     * Remove the specified booking.
     */
    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()
            ->route('bookings.index')
            ->with('success', 'Booking deleted successfully.');
    }

    /**
     * Generate the next booking code.
     */
    private function generateBookingCode(): string
    {
        $lastBooking = Booking::latest('id')->first();

        $nextNumber = $lastBooking
            ? $lastBooking->id + 1
            : 1;

        return 'BOOK-' . str_pad(
            $nextNumber,
            6,
            '0',
            STR_PAD_LEFT
        );
    }
}