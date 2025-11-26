<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleDocument;
use App\Models\VehiclePhoto;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:vehicle-list|vehicle-create|vehicle-edit|vehicle-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:vehicle-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:vehicle-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:vehicle-delete', ['only' => ['destroy']]);
    }

    /* -------------------------------------
     * LIST VEHICLES
     * ------------------------------------- */
    public function index()
    {
        $vehicles = Vehicle::latest()->paginate(10);
        return view('vehicle.index', compact('vehicles'));
    }

    /* -------------------------------------
     * SHOW CREATE FORM
     * ------------------------------------- */
    public function create()
    {
        return view('vehicle.create');
    }

    /* -------------------------------------
     * STORE VEHICLE
     * ------------------------------------- */
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'make' => 'required',
            'model' => 'required',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
            'number_plate' => 'required|unique:vehicles,number_plate',
            'market_value' => 'required|numeric|min:0',
            'forced_sale_value' => 'required|numeric|min:0',
            'net_value' => 'required|numeric|min:0',
        ]);

        $vehicle = Vehicle::create($request->all());

        return redirect()->route('vehicles.show', $vehicle->id)
                         ->with('success', 'Vehicle added successfully.');
    }

    /* -------------------------------------
     * SHOW VEHICLE
     * ------------------------------------- */
    public function show(Vehicle $vehicle)
    {
        return view('vehicle.show', compact('vehicle'));
    }

    /* -------------------------------------
     * EDIT VEHICLE
     * ------------------------------------- */
    public function edit(Vehicle $vehicle)
    {
        return view('vehicle.edit', compact('vehicle'));
    }

    /* -------------------------------------
     * UPDATE VEHICLE
     * ------------------------------------- */
    public function update(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'type' => 'required',
            'make' => 'required',
            'model' => 'required',
            'year' => 'required|integer|min:1900|max:' . date('Y'),
        ]);

        $vehicle->update($request->all());

        return redirect()->route('vehicles.show', $vehicle->id)
                         ->with('success', 'Vehicle updated successfully.');
    }

    /* -------------------------------------
     * DELETE VEHICLE
     * ------------------------------------- */
    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return back()->with('success', 'Vehicle deleted successfully.');
    }
}
