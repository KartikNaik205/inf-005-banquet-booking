<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVendorRequest;
use App\Http\Requests\UpdateVendorRequest;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VendorController extends Controller
{
    /**
     * Display a listing of vendors.
     */
    public function index(): View
    {
        $vendors = Vendor::latest()->paginate(10);

        return view('vendors.index', compact('vendors'));
    }

    /**
     * Show the form for creating a new vendor.
     */
    public function create(): View
    {
        return view('vendors.create');
    }

    /**
     * Store a newly created vendor.
     */
    public function store(StoreVendorRequest $request): RedirectResponse
    {
        $vendor = Vendor::create([
            ...$request->validated(),
            'vendor_code' => 'VND-' . str_pad(
                (string) ((Vendor::max('id') ?? 0) + 1),
                6,
                '0',
                STR_PAD_LEFT
            ),
        ]);

        return redirect()
            ->route('vendors.show', $vendor)
            ->with('success', 'Vendor created successfully.');
    }

    /**
     * Display the specified vendor.
     */
    public function show(Vendor $vendor): View
    {
        return view('vendors.show', compact('vendor'));
    }

    /**
     * Show the form for editing the specified vendor.
     */
    public function edit(Vendor $vendor): View
    {
        return view('vendors.edit', compact('vendor'));
    }

    /**
     * Update the specified vendor.
     */
    public function update(
        UpdateVendorRequest $request,
        Vendor $vendor
    ): RedirectResponse {
        $vendor->update($request->validated());

        return redirect()
            ->route('vendors.show', $vendor)
            ->with('success', 'Vendor updated successfully.');
    }

    /**
     * Remove the specified vendor.
     */
    public function destroy(Vendor $vendor): RedirectResponse
    {
        $vendor->delete();

        return redirect()
            ->route('vendors.index')
            ->with('success', 'Vendor deleted successfully.');
    }
}
