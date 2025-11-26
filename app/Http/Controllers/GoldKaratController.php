<?php

namespace App\Http\Controllers;

use App\Models\GoldKarat;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class GoldKaratController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:karat-list|karat-create|karat-edit|karat-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:karat-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:karat-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:karat-delete', ['only' => ['destroy']]);
    }

    public function index(): View
    {
        $karats = GoldKarat::latest()->paginate(10);
        return view('karats.index', compact('karats'));
    }

    public function create(): View
    {
        return view('karats.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|max:255',
            // 'purity' => 'required|numeric|min:0|max:100',
            'price_per_gram' => 'required|numeric|min:0',
        ]);

GoldKarat::create([
    'name' => $request->name,
    'price_per_gram' => $request->price_per_gram,
    'active' => $request->active ?? 1,
    'purity' => 100, // 🔥 Default purity
]);

        return redirect()->route('karats.index')
            ->with('success', 'Karat added successfully.');
    }

    public function edit(GoldKarat $karat): View
    {
        return view('karats.edit', compact('karat'));
    }

    public function update(Request $request, GoldKarat $karat): RedirectResponse
    {
        $request->validate([
            'name' => 'required|max:255',
            // 'purity' => 'required|numeric|min:0|max:100',
            'price_per_gram' => 'required|numeric|min:0',
        ]);

$karat->update([
    'name' => $request->name,
    'price_per_gram' => $request->price_per_gram,
    'active' => $request->active ?? 1,
    'purity' => $karat->purity ?? 100, // keep existing or default
]);

        return redirect()->route('karats.index')
            ->with('success', 'Karat updated successfully.');
    }

    public function destroy(GoldKarat $karat): RedirectResponse
    {
        $karat->delete();

        return redirect()->route('karats.index')
            ->with('success', 'Karat deleted successfully.');
    }
}
