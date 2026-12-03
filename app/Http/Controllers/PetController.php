<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Shelter;
use Illuminate\Http\Request;
use App\Http\Requests\StorePetRequest;
use App\Http\Requests\UpdatePetRequest;

class PetController extends Controller
{
    private function authorizePetOwner(Pet $pet): void
{
    $user = request()->user();

    abort_unless(
        $user->is_admin || $pet->user_id === $user->id,
        403
    );
}
    // Public pet listing
    public function index(Request $request)
    {
        $query = Pet::with('shelter')
            ->where('status', 'Available');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('species')) {
            $query->where('species', $request->species);
        }

        $pets = $query->latest()->paginate(8)->withQueryString();

        return view('pets.index', compact('pets'));
    }

    // Public pet details
    public function show(Pet $pet)
    {
        $pet->load(['shelter', 'medicalRecords']);

        return view('pets.show', compact('pet'));
    }

    // Admin pet listing
    public function adminIndex(Request $request)
    {
        $query = Pet::with('shelter');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('species')) {
            $query->where('species', $request->species);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pets = $query->latest()->paginate(10)->withQueryString();

        return view('admin.pets.index', compact('pets'));
    }

    // Show create form
    public function create()
    {
        $shelters = Shelter::orderBy('name')->get();

        return view('admin.pets.create', compact('shelters'));
    }

    // Save new pet
    public function store(StorePetRequest $request)
    {
        $data = $request->validated();

        $data['user_id'] = $request->user()->id;

        Pet::create($data);

        return redirect()->route('admin.pets.index')
            ->with('success', 'Pet added successfully!');
    }

    // Show edit form
    public function edit(Pet $pet)
    {
        $this->authorizePetOwner($pet);

        $shelters = Shelter::orderBy('name')->get();

        return view('admin.pets.edit', compact('pet', 'shelters'));
    }

    // Update pet
    public function update(UpdatePetRequest $request, Pet $pet)
    {
        $this->authorizePetOwner($pet);

        $pet->update($request->validated());

        return redirect()->route('admin.pets.index')
            ->with('success', 'Pet updated successfully!');
    }

    // Delete pet
    public function destroy(Pet $pet)
    {
        $this->authorizePetOwner($pet);
        
        $pet->delete();

        return redirect()->route('admin.pets.index')
            ->with('success', 'Pet deleted successfully!');
    }
}
