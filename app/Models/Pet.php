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

        // Photo URL chosen by species and pet id
    public function photoUrl(int $imageWidth = 900): string
    {
        $dogPhotoIds = [
            'photo-1552053831-71594a27632d', 'photo-1543466835-00a7907e9de1',
            'photo-1548199973-03cce0bbc87b', 'photo-1583337130417-3346a1be7dee',
            'photo-1551717743-49959800b1f6', 'photo-1537151608828-ea2b11777ee8',
            'photo-1544568100-847a948585b9', 'photo-1516734212186-a967f81ad0d7',
            'photo-1534361960057-19889db9621e', 'photo-1517849845537-4d257902454a',
        ];

        $catPhotoIds = [
            'photo-1514888286974-6c03e2ca1dba', 'photo-1573865526739-10659fec78a5',
            'photo-1533738363-b7f9aef128ce', 'photo-1511044568932-338cba0ad803',
            'photo-1495360010541-f48722b34f7d', 'photo-1518791841217-8f162f1e1131',
            'photo-1526336024174-e58f5cdd8e13', 'photo-1543852786-1cf6624b9987',
            'photo-1495360010541-f48722b34f7d', 'photo-1513360371669-4adf3dd7dff8',
        ];

        $photoIndex = ($this->id - 1) % 10;
        $photoId = strtolower($this->species) === 'cat'
            ? $catPhotoIds[$photoIndex]
            : $dogPhotoIds[$photoIndex];

        return "https://images.unsplash.com/{$photoId}?auto=format&fit=crop&w={$imageWidth}&q=85";
    }
}
