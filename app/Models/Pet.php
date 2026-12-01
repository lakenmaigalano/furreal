<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
class Pet extends Model
{
    use HasFactory;

    protected $fillable = [
        'shelter_id',
        'user_id',
        'name',
        'species',
        'breed',
        'age',
        'gender',
        'description',
        'status',
    ];

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class);
    }
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function adopters(): BelongsToMany
    {
        return $this->belongsToMany(Adopter::class, 'pet_adopter')
        ->withPivot('status', 'applied_on')
        ->withTimestamps();
    }
    // Format pet name automatically
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => ucfirst(strtolower($value)),
            set: fn ($value) => trim($value)
        );
    }

    // Format pet species automatically
    protected function species(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => ucfirst(strtolower($value)),
            set: fn ($value) => trim($value)
        );
    }
}
