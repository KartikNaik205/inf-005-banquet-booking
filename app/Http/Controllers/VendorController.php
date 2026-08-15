<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVendorRequest;
use App\Http\Requests\UpdateVendorRequest;
use App\Models\Vendor;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class VendorController extends Controller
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
     * Display a listing of vendors.
     */
    public function index(): View
    {
        $vendors = Vendor::latest()->paginate(10);

        return view(
            'vendors.index',
            compact('vendors')
        );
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
    public function store(
        StoreVendorRequest $request
    ): RedirectResponse {
        $vendor = Vendor::create([
            ...$request->validated(),
            'vendor_code' => 'VND-' . str_pad(
                (string) ((Vendor::max('id') ?? 0) + 1),
                6,
                '0',
                STR_PAD_LEFT
            ),
        ]);

        /*
         * Create notification after successful creation.
         */
        $this->notificationService->sendToCurrentUser(
            'vendor_created',
            'Vendor Created',
            "Vendor {$vendor->vendor_code} has been created successfully.",
            [
                'vendor_id' => $vendor->id,
                'vendor_code' => $vendor->vendor_code,
                'name' => $vendor->name,
            ]
        );

        return redirect()
            ->route('vendors.show', $vendor)
            ->with(
                'success',
                'Vendor created successfully.'
            );
    }


    /**
     * Display the specified vendor.
     */
    public function show(Vendor $vendor): View
    {
        return view(
            'vendors.show',
            compact('vendor')
        );
    }


    /**
     * Show the form for editing the specified vendor.
     */
    public function edit(Vendor $vendor): View
    {
        return view(
            'vendors.edit',
            compact('vendor')
        );
    }


    /**
     * Update the specified vendor.
     */
    public function update(
        UpdateVendorRequest $request,
        Vendor $vendor
    ): RedirectResponse {
        $vendor->update(
            $request->validated()
        );

        /*
         * Create notification after successful update.
         */
        $this->notificationService->sendToCurrentUser(
            'vendor_updated',
            'Vendor Updated',
            "Vendor {$vendor->vendor_code} has been updated successfully.",
            [
                'vendor_id' => $vendor->id,
                'vendor_code' => $vendor->vendor_code,
                'name' => $vendor->name,
            ]
        );

        return redirect()
            ->route('vendors.show', $vendor)
            ->with(
                'success',
                'Vendor updated successfully.'
            );
    }


    /**
     * Remove the specified vendor.
     */
    public function destroy(
        Vendor $vendor
    ): RedirectResponse {
        /*
         * Store required information before deletion.
         */
        $vendorId = $vendor->id;
        $vendorCode = $vendor->vendor_code;
        $vendorName = $vendor->name;

        /*
         * Delete vendor.
         */
        $vendor->delete();

        /*
         * Create notification after successful deletion.
         */
        $this->notificationService->sendToCurrentUser(
            'vendor_deleted',
            'Vendor Deleted',
            "Vendor {$vendorCode} has been deleted successfully.",
            [
                'vendor_id' => $vendorId,
                'vendor_code' => $vendorCode,
                'name' => $vendorName,
            ]
        );

        return redirect()
            ->route('vendors.index')
            ->with(
                'success',
                'Vendor deleted successfully.'
            );
    }
}