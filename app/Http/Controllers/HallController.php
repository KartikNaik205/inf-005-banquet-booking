<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHallRequest;
use App\Http\Requests\UpdateHallRequest;
use App\Models\Hall;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HallController extends Controller
{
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
    public function store(StoreHallRequest $request): RedirectResponse
    {
        $hall = Hall::create([
            ...$request->validated(),
            'hall_code' => $this->generateHallCode(),
        ]);

        return redirect()
            ->route('halls.show', $hall)
            ->with('success', 'Hall created successfully.');
    }

    /**
     * Display the specified hall.
     */
    public function show(Hall $hall): View
    {
        return view('halls.show', compact('hall'));
    }

    /**
     * Show the form for editing the specified hall.
     */
    public function edit(Hall $hall): View
    {
        return view('halls.edit', compact('hall'));
    }

    /**
     * Update the specified hall.
     */
    public function update(
        UpdateHallRequest $request,
        Hall $hall
    ): RedirectResponse {
        $hall->update($request->validated());

        return redirect()
            ->route('halls.show', $hall)
            ->with('success', 'Hall updated successfully.');
    }

    /**
     * Remove the specified hall.
     */
    public function destroy(Hall $hall): RedirectResponse
    {
        $hall->delete();

        return redirect()
            ->route('halls.index')
            ->with('success', 'Hall deleted successfully.');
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

        return 'HALL-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
    }
}
