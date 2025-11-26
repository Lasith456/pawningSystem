<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:customer-list|customer-create|customer-edit|customer-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:customer-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:customer-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:customer-delete', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of customers.
     */
    public function index(Request $request): View
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('nic', 'like', "%$search%")
                  ->orWhere('mobile', 'like', "%$search%");
            });
        }

        $customers = $query->latest()->paginate(10);
        $i = (request()->input('page', 1) - 1) * 10;

        return view('customers.index', compact('customers', 'i'));
    }

    /**
     * Show the form for creating.
     */
    public function create(): View
    {
        return view('customers.create');
    }

    /**
     * Store new customer.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nic' => 'required|string|max:20|unique:customers,nic',
            'address' => 'required|string',
            'mobile' => 'required|string|max:15',
            'email' => 'nullable|email',
            'birthday' => 'nullable|date',
            'age' => 'nullable|integer|min:1|max:120',
        ]);

        // Auto age calculation
        if ($request->birthday) {
            $validated['age'] = Carbon::parse($request->birthday)->age;
        }

        Customer::create($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer created successfully.');
    }

    /**
     * Show customer.
     */
    public function show(Customer $customer): View
    {
        return view('customers.show', compact('customer'));
    }

    /**
     * Edit customer.
     */
    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Update customer.
     */
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nic' => 'required|string|max:20|unique:customers,nic,' . $customer->id,
            'address' => 'required|string',
            'mobile' => 'required|string|max:15',
            'email' => 'nullable|email',
            'birthday' => 'nullable|date',
            'age' => 'nullable|integer|min:1|max:120',
        ]);

        if ($request->birthday) {
            $validated['age'] = Carbon::parse($request->birthday)->age;
        }

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    /**
     * Delete customer.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}
