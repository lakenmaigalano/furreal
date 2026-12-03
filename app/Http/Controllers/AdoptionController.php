<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Adopter;
use Illuminate\Http\Request;
use App\Rules\PhilippinePhoneNumber;

class AdoptionController extends Controller
{
    public function create(Pet $pet)
    {
        if ($pet->status !== 'Available') {
            return redirect()->route('pets.show', $pet)
                ->with('error', 'This pet is no longer available for adoption.');
        }

        return view('adoptions.create', compact('pet'));
    }

    public function store(Request $request, Pet $pet)
    {
        if ($pet->status !== 'Available') {
            return redirect()->route('pets.show', $pet)
                ->with('error', 'This pet is no longer available for adoption.');
        }

        $validated = $request->validate([
            'phone' => ['required', 'string', new PhilippinePhoneNumber],
            'address' => ['required', 'string', 'max:255'],
        ]);

        $adopter = Adopter::updateOrCreate(
            ['user_id' => $request->user()->id],
            $validated
        );

        if ($adopter->pets()->where('pets.id', $pet->id)->exists()) {
            return redirect()->route('pets.show', $pet)
                ->with('error', 'You have already applied for this pet.');
        }

        $adopter->pets()->syncWithoutDetaching([
        $pet->id => [
            'status' => 'Pending',
            'applied_on' => now(),
        ],
        ]);

        return redirect()->route('pets.show', $pet)
            ->with('success', 'Your adoption application has been submitted!');
    }
    public function adminIndex()
{
    $adopters = Adopter::with(['user', 'pets'])
        ->whereHas('pets')
        ->latest()
        ->get();

    return view('admin.adoptions.index', compact('adopters'));
}


public function updateStatus(Request $request, Adopter $adopter, Pet $pet)
{
    $validated = $request->validate([
        'status' => ['required', 'in:Approved,Rejected'],
    ]);

    // Check if the application exists.
    if (!$adopter->pets()->whereKey($pet->id)->exists()) {
        abort(404);
    }

    // Update the application status.
    $adopter->pets()->updateExistingPivot($pet->id, [
        'status' => $validated['status'],
    ]);

    // Update pet status when approved.
    if ($validated['status'] === 'Approved') {
        $pet->update([
            'status' => 'Adopted',
        ]);
    }

    return redirect()->route('admin.adoptions.index')
        ->with('success', 'Application status updated successfully!');
}

}
