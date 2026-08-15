<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHallRequest;
use App\Http\Requests\UpdateHallRequest;
use App\Models\Hall;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HallController extends Controller
{
    /**
     * Notification service.
     */
    protected NotificationService $notificationService;

    /**
     * Create a new controller instance.
     */
    public function __construct(
        NotificationService $notificationService
    ) {
        $this->notificationService = $notificationService;
    }


    /**
     * Display a listing of halls.
     */
    public function index(): View
    {
        $halls = Hall::latest()->paginate(10);

        return view('halls.index', compact('halls'));
    }


    /**
     * Show the form for creating a new hall.
     */
    public function create(): View
    {
        return view('halls.create');
    }


    /**
     * Store a newly created hall.
     */
    public function store(
        StoreHallRequest $request
    ): RedirectResponse {
        $hall = Hall::create([
            ...$request->validated(),
            'hall_code' => $this->generateHallCode(),
        ]);

        /*
         * Create notification after successful creation.
         */
        $this->notificationService->sendToCurrentUser(
            'hall_created',
            'Hall Created',
            "Hall {$hall->hall_code} has been created successfully.",
            [
                'hall_id' => $hall->id,
                'hall_code' => $hall->hall_code,
                'name' => $hall->name,
            ]
        );

        return redirect()
            ->route('halls.show', $hall)
            ->with(
                'success',
                'Hall created successfully.'
            );
    }


    /**
     * Display the specified hall.
     */
    public function show(Hall $hall): View
    {
        return view(
            'halls.show',
            compact('hall')
        );
    }


    /**
     * Show the form for editing the specified hall.
     */
    public function edit(Hall $hall): View
    {
        return view(
            'halls.edit',
            compact('hall')
        );
    }


    /**
     * Update the specified hall.
     */
    public function update(
        UpdateHallRequest $request,
        Hall $hall
    ): RedirectResponse {
        $hall->update(
            $request->validated()
        );

        /*
         * Create notification after successful update.
         */
        $this->notificationService->sendToCurrentUser(
            'hall_updated',
            'Hall Updated',
            "Hall {$hall->hall_code} has been updated successfully.",
            [
                'hall_id' => $hall->id,
                'hall_code' => $hall->hall_code,
                'name' => $hall->name,
            ]
        );

        return redirect()
            ->route('halls.show', $hall)
            ->with(
                'success',
                'Hall updated successfully.'
            );
    }


    /**
     * Remove the specified hall.
     */
    public function destroy(
        Hall $hall
    ): RedirectResponse {
        /*
         * Store required information before deletion.
         */
        $hallId = $hall->id;
        $hallCode = $hall->hall_code;
        $hallName = $hall->name;

        /*
         * Delete hall.
         */
        $hall->delete();

        /*
         * Create notification after successful deletion.
         */
        $this->notificationService->sendToCurrentUser(
            'hall_deleted',
            'Hall Deleted',
            "Hall {$hallCode} has been deleted successfully.",
            [
                'hall_id' => $hallId,
                'hall_code' => $hallCode,
                'name' => $hallName,
            ]
        );

        return redirect()
            ->route('halls.index')
            ->with(
                'success',
                'Hall deleted successfully.'
            );
    }


    /**
     * Generate the next hall code.
     */
    private function generateHallCode(): string
    {
        $lastHall = Hall::latest('id')->first();

        $nextNumber = $lastHall
            ? $lastHall->id + 1
            : 1;

        return 'HALL-' . str_pad(
            $nextNumber,
            6,
            '0',
            STR_PAD_LEFT
        );
    }
}