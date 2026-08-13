<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Display a listing of events.
     */
    public function index(): View
    {
        $events = Event::latest()
            ->paginate(10);

        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new event.
     */
    public function create(): View
    {
        return view('events.create');
    }

    /**
     * Store a newly created event.
     */
    public function store(StoreEventRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        /*
         * ---------------------------------------------------------
         * Event duration
         * ---------------------------------------------------------
         */

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);

        $validated['number_of_days'] = $startDate->diffInDays($endDate) + 1;

        /*
         * Keep the existing event_date field synchronized
         * with the event start date.
         */
        $validated['event_date'] = $validated['start_date'];

        /*
         * Generate event code.
         */
        $validated['event_code'] = $this->generateEventCode();

        $event = Event::create($validated);

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event created successfully.');
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event): View
    {
        return view('events.show', compact('event'));
    }

    /**
     * Show the form for editing the specified event.
     */
    public function edit(Event $event): View
    {
        return view('events.edit', compact('event'));
    }

    /**
     * Update the specified event.
     */
    public function update(
        UpdateEventRequest $request,
        Event $event
    ): RedirectResponse {
        $validated = $request->validated();

        /*
         * ---------------------------------------------------------
         * Recalculate event duration
         * ---------------------------------------------------------
         */

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);

        $validated['number_of_days'] = $startDate->diffInDays($endDate) + 1;

        /*
         * Keep event_date synchronized with start_date.
         */
        $validated['event_date'] = $validated['start_date'];

        $event->update($validated);

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event updated successfully.');
    }

    /**
     * Remove the specified event.
     */
    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('success', 'Event deleted successfully.');
    }

    /**
     * Generate the next event code.
     */
    private function generateEventCode(): string
    {
        $lastEvent = Event::latest('id')->first();

        $nextNumber = $lastEvent
            ? $lastEvent->id + 1
            : 1;

        return 'EVT-' . str_pad(
            $nextNumber,
            6,
            '0',
            STR_PAD_LEFT
        );
    }
}