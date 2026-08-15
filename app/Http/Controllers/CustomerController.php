<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerController extends Controller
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
     * Display a listing of customers.
     */
    public function index(): View
    {
        $customers = Customer::latest()->paginate(10);

        return view(
            'customers.index',
            compact('customers')
        );
    }


    /**
     * Show the form for creating a new customer.
     */
    public function create(): View
    {
        return view('customers.create');
    }


    /**
     * Store a newly created customer.
     */
    public function store(
        StoreCustomerRequest $request
    ): RedirectResponse {
        $customer = Customer::create([
            ...$request->validated(),
            'customer_code' => $this->generateCustomerCode(),
        ]);

        /*
         * Create notification after successful creation.
         */
        $this->notificationService->sendToCurrentUser(
            'customer_created',
            'Customer Created',
            "Customer {$customer->customer_code} has been created successfully.",
            [
                'customer_id' => $customer->id,
                'customer_code' => $customer->customer_code,
                'name' => $customer->name,
                'email' => $customer->email,
            ]
        );

        return redirect()
            ->route('customers.show', $customer)
            ->with(
                'success',
                'Customer created successfully.'
            );
    }


    /**
     * Display the specified customer.
     */
    public function show(Customer $customer): View
    {
        return view(
            'customers.show',
            compact('customer')
        );
    }


    /**
     * Show the form for editing the specified customer.
     */
    public function edit(Customer $customer): View
    {
        return view(
            'customers.edit',
            compact('customer')
        );
    }


    /**
     * Update the specified customer.
     */
    public function update(
        UpdateCustomerRequest $request,
        Customer $customer
    ): RedirectResponse {
        $customer->update(
            $request->validated()
        );

        /*
         * Create notification after successful update.
         */
        $this->notificationService->sendToCurrentUser(
            'customer_updated',
            'Customer Updated',
            "Customer {$customer->customer_code} has been updated successfully.",
            [
                'customer_id' => $customer->id,
                'customer_code' => $customer->customer_code,
                'name' => $customer->name,
                'email' => $customer->email,
            ]
        );

        return redirect()
            ->route('customers.show', $customer)
            ->with(
                'success',
                'Customer updated successfully.'
            );
    }


    /**
     * Remove the specified customer.
     */
    public function destroy(
        Customer $customer
    ): RedirectResponse {
        /*
         * Store required information before deletion.
         */
        $customerId = $customer->id;
        $customerCode = $customer->customer_code;
        $customerName = $customer->name;
        $customerEmail = $customer->email;

        /*
         * Delete customer.
         */
        $customer->delete();

        /*
         * Create notification after successful deletion.
         */
        $this->notificationService->sendToCurrentUser(
            'customer_deleted',
            'Customer Deleted',
            "Customer {$customerCode} has been deleted successfully.",
            [
                'customer_id' => $customerId,
                'customer_code' => $customerCode,
                'name' => $customerName,
                'email' => $customerEmail,
            ]
        );

        return redirect()
            ->route('customers.index')
            ->with(
                'success',
                'Customer deleted successfully.'
            );
    }


    /**
     * Generate the next customer code.
     */
    private function generateCustomerCode(): string
    {
        $lastCustomer = Customer::latest('id')->first();

        $nextNumber = $lastCustomer
            ? $lastCustomer->id + 1
            : 1;

        return 'CUS-' . str_pad(
            $nextNumber,
            6,
            '0',
            STR_PAD_LEFT
        );
    }
}