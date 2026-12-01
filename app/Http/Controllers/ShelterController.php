<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shelter;

class ShelterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $shelters = Shelter::withCount('pets')
        ->latest()
        ->paginate(10);

    return view('admin.shelters.index', compact('shelters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(){
        return view('admin.shelters.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'address' => ['required', 'string', 'max:255'],
        'contact_number' => ['required', 'string', 'max:30'],
    ]);

    Shelter::create($validated);

    return redirect()->route('admin.shelters.index')
        ->with('success', 'Shelter added successfully!');
    }

    public function edit(Shelter $shelter)
    {
        return view('admin.shelters.edit', compact('shelter'));
    }
    public function update(Request $request, Shelter $shelter)
    {
        $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'address' => ['required', 'string', 'max:255'],
        'contact_number' => ['required', 'string', 'max:30'],
    ]);

        $shelter->update($validated);

        return redirect()->route('admin.shelters.index')
            ->with('success', 'Shelter updated successfully!');
    }
    public function destroy(Shelter $shelter)
    {
        if ($shelter->pets()->exists()) {
        return redirect()->route('admin.shelters.index')
            ->with('error', 'Cannot delete this shelter because it still has pets.');
    }

        $shelter->delete();

    return redirect()->route('admin.shelters.index')
        ->with('success', 'Shelter deleted successfully!');
    }

    public function show(Shelter $shelter)
    {
        $shelter->load('pets');

        $medicalRecords = $shelter->medicalRecords()
            ->with('pet')
            ->latest()
            ->get();

        return view('admin.shelters.show', compact(
            'shelter',
            'medicalRecords'
    ));
    }

    /**
     * Show the form for editing the specified resource.
     */
}
