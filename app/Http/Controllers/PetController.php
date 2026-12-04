<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePetRequest;
use App\Http\Requests\UpdatePetRequest;
use App\Models\Pet;
use App\Models\Shelter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PetController extends Controller
{
    private function authorizePetOwner(Pet $pet): void
    {
        abort_unless(Gate::allows('manage-pet', $pet), 403);
    }

    // Public listing
    public function index(Request $request)
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

        $query = Pet::with('shelter')->where('status', 'Available');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('species')) {
            $query->where('species', $request->species);
        }

        $pets = $query->latest()->paginate(8)->withQueryString();

        $queryCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        return view('pets.index', compact('pets', 'queryCount'));
    }

    public function show(Pet $pet)
    {
        $pet->load(['shelter', 'medicalRecords']);

        $currentUserHasApplied = auth()->check()
            && (auth()->user()->adopter?->pets()->whereKey($pet->id)->exists() ?? false);

        return view('pets.show', compact('pet', 'currentUserHasApplied'));
    }

    // Admin listing
    public function adminIndex(Request $request)
    {
        DB::flushQueryLog();
        DB::enableQueryLog();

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

        $queryCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        return view('admin.pets.index', compact('pets', 'queryCount'));
    }

    public function create()
    {
        $shelters = Shelter::orderBy('name')->get();

        return view('admin.pets.create', compact('shelters'));
    }

    public function store(StorePetRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;          // poster from the account

        if (! $request->user()->is_admin) {
            $data['status'] = 'Available';                // users cannot choose a status
        }

        $pet = Pet::create($data);

        return redirect()->route('pets.show', $pet)
            ->with('success', 'Pet added successfully!');
    }

    public function edit(Pet $pet)
    {
        $this->authorizePetOwner($pet);

        $shelters = Shelter::orderBy('name')->get();

        return view('admin.pets.edit', compact('pet', 'shelters'));
    }

    public function update(UpdatePetRequest $request, Pet $pet)
    {
        $this->authorizePetOwner($pet);

        $data = $request->validated();

        if (! $request->user()->is_admin) {
            unset($data['status']);
        }

        $pet->update($data);

        return redirect()->route('pets.show', $pet)
            ->with('success', 'Pet updated successfully!');
    }

    public function destroy(Request $request, Pet $pet)
    {
        $this->authorizePetOwner($pet);

        $pet->delete();

        return redirect()
            ->route($request->user()->is_admin ? 'admin.pets.index' : 'pets.index')
            ->with('success', 'Pet deleted successfully!');
    }
}