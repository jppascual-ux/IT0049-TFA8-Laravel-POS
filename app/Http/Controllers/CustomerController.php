<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * TFA8 — Resource controller for customer accounts.
 *
 * Registered with a single line in routes/web.php:
 *     Route::resource('customers', CustomerController::class);
 * which maps the seven conventional actions below.
 */
class CustomerController extends Controller
{
    /**
     * GET /customers — list customers (with search and pagination).
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $customers = Customer::query()
            ->search($search)
            ->orderBy('full_name')
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    /**
     * GET /customers/create — show the empty form.
     */
    public function create(): View
    {
        return view('customers.create', ['customer' => new Customer]);
    }

    /**
     * POST /customers — validate (StoreCustomerRequest) and save.
     */
    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        $customer = Customer::create($request->validated());

        return redirect()->route('customers.show', $customer)
            ->with('status', 'Customer added.');
    }

    /**
     * GET /customers/{customer} — show one customer.
     */
    public function show(Customer $customer): View
    {
        return view('customers.show', compact('customer'));
    }

    /**
     * GET /customers/{customer}/edit — show the form pre-filled.
     */
    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * PUT/PATCH /customers/{customer} — validate (UpdateCustomerRequest) and save changes.
     */
    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        return redirect()->route('customers.show', $customer)
            ->with('status', 'Changes saved.');
    }

    /**
     * DELETE /customers/{customer} — delete the customer.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('status', 'Customer deleted.');
    }
}
