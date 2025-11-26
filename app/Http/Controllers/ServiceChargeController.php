<?php

namespace App\Http\Controllers;

use App\Models\ServiceCharge;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ServiceChargeController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:service-charge-list|service-charge-create|service-charge-edit|service-charge-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:service-charge-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:service-charge-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:service-charge-delete', ['only' => ['destroy']]);
    }

    public function index(): View
    {
        $serviceCharges = ServiceCharge::latest()->paginate(10);
        return view('service_charges.index', compact('serviceCharges'));
    }

    public function create(): View
    {
        return view('service_charges.create', [
            'serviceCharge' => new ServiceCharge()
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|max:255',
            'percentage' => 'required|numeric|min:0|max:100',
            'grace_days' => 'required|integer|min:0',
        ]);

        ServiceCharge::create($request->all());

        return redirect()->route('service_charges.index')
            ->with('success', 'Service charge added successfully.');
    }

    public function edit(ServiceCharge $serviceCharge): View
    {
        return view('service_charges.edit', compact('serviceCharge'));
    }

    public function update(Request $request, ServiceCharge $serviceCharge): RedirectResponse
    {
        $request->validate([
            'name' => 'required|max:255',
            'percentage' => 'required|numeric|min:0|max:100',
            'grace_days' => 'required|integer|min:0',
        ]);

        $serviceCharge->update($request->all());

        return redirect()->route('service_charges.index')
            ->with('success', 'Service charge updated successfully.');
    }

    public function destroy(ServiceCharge $serviceCharge): RedirectResponse
    {
        $serviceCharge->delete();

        return redirect()->route('service_charges.index')
            ->with('success', 'Service charge deleted successfully.');
    }
}
