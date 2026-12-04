<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdoptionRequest;
use App\Http\Requests\UpdateAdoptionStatusRequest;
use App\Models\Adopter;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdoptionController extends Controller
{
    public function create(Request $request, Pet $pet)
    {
        if ($pet->status !== 'Available') {
            return redirect()->route('pets.show', $pet)
                ->with('error', 'This pet is no longer available for adoption.');
        }

        if ($pet->user_id === $request->user()->id) {
            return redirect()->route('pets.show', $pet)
                ->with('error', 'You cannot apply for a pet you posted.');
        }

        return view('adoptions.create', compact('pet'));
    }

    public function store(StoreAdoptionRequest $request, Pet $pet)
    {
        $result = DB::transaction(function () use ($request, $pet) {
            $lockedPet = Pet::whereKey($pet->id)->lockForUpdate()->first();

            if ($lockedPet->status !== 'Available') {
                return 'unavailable';
            }
            if ($lockedPet->user_id === $request->user()->id) {
                return 'own';
            }

            $adopter = Adopter::updateOrCreate(
                ['user_id' => $request->user()->id],
                $request->validated()
            );

            if ($adopter->pets()->whereKey($pet->id)->exists()) {
                return 'duplicate';
            }

            $adopter->pets()->syncWithoutDetaching([
                $pet->id => ['status' => 'Pending', 'applied_on' => now()],
            ]);

            return 'submitted';
        });

        $back = redirect()->route('pets.show', $pet);

        return match ($result) {
            'unavailable' => $back->with('error', 'This pet is no longer available for adoption.'),
            'own'         => $back->with('error', 'You cannot apply for a pet you posted.'),
            'duplicate'   => $back->with('error', 'You have already applied for this pet.'),
            default       => $back->with('success', 'Your adoption application has been submitted!'),
        };
    }

    // Withdraw an application (removes the pivot link)
    public function destroy(Request $request, Pet $pet)
    {
        $adopter = $request->user()->adopter;

        abort_unless($adopter && $adopter->pets()->whereKey($pet->id)->exists(), 404);

        $adopter->pets()->detach($pet->id);

        return redirect()->route('pets.show', $pet)
            ->with('success', 'Your application has been withdrawn.');
    }

    public function adminIndex()
    {
        $adopters = Adopter::with(['user', 'pets'])
            ->whereHas('pets')
            ->latest()
            ->paginate(10);

        return view('admin.adoptions.index', compact('adopters'));
    }

    public function updateStatus(UpdateAdoptionStatusRequest $request, Adopter $adopter, Pet $pet)
    {
        $application = $adopter->pets()->whereKey($pet->id)->first();
        abort_if(! $application, 404);

        if ($application->pivot->status !== 'Pending') {
            return back()->with('error', 'This application has already been decided.');
        }

        $status = $request->validated()['status'];

        DB::transaction(function () use ($adopter, $pet, $status) {
            $adopter->pets()->updateExistingPivot($pet->id, ['status' => $status]);

            if ($status === 'Approved') {
                $pet->update(['status' => 'Adopted']);

                // Reject every other pending application for this pet
                $otherIds = $pet->adopters()
                    ->wherePivot('status', 'Pending')
                    ->where('adopters.id', '!=', $adopter->id)
                    ->pluck('adopters.id');

                foreach ($otherIds as $id) {
                    $pet->adopters()->updateExistingPivot($id, ['status' => 'Rejected']);
                }
            }
        });

        return redirect()->route('admin.adoptions.index')
            ->with('success', 'Application status updated successfully!');
    }
}