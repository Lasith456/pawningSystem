<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehiclePhoto;
use App\Models\VehicleDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VehicleUploadController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:vehicle-edit');
    }

    // MAIN UPLOAD PAGE
    public function index(Vehicle $vehicle)
    {
        return view('vehicle.uploads.index', [
            'vehicle' => $vehicle,
            'photos' => $vehicle->photos,
            'documents' => $vehicle->documents,
        ]);
    }

    // UPLOAD PHOTO
    public function uploadPhoto(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'photo' => 'required|image|max:4096', // 4MB
            'angle' => 'required|string|max:50',
        ]);

        $path = $request->file('photo')->store('vehicle_photos', 'public');

        VehiclePhoto::create([
            'vehicle_id' => $vehicle->id,
            'file_path'  => $path,
            'angle'      => $request->angle,
        ]);

        return back()->with('success', 'Photo uploaded successfully.');
    }

    // DELETE PHOTO
    public function deletePhoto(VehiclePhoto $photo)
    {
        Storage::disk('public')->delete($photo->file_path);
        $photo->delete();

        return back()->with('success', 'Photo deleted successfully.');
    }

    // UPLOAD DOCUMENT
    public function uploadDocument(Request $request, Vehicle $vehicle)
    {
        $request->validate([
            'document' => 'required|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB
            'type'     => 'required|string|max:50',
        ]);

        $path = $request->file('document')->store('vehicle_documents', 'public');

        VehicleDocument::create([
            'vehicle_id' => $vehicle->id,
            'type'       => $request->type,
            'file_path'  => $path,
        ]);

        return back()->with('success', 'Document uploaded successfully.');
    }

    // DELETE DOCUMENT
    public function deleteDocument(VehicleDocument $document)
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document deleted successfully.');
    }
}
