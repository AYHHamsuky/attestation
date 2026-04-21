<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'emoji',
    ];

    /**
     * Get all users belonging to this department.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all attestations for this department.
     */
    public function attestations(): HasMany
    {
        return $this->hasMany(Attestation::class);
    }

    /**
     * Get all attestation templates for this department.
     */
    public function templates(): HasMany
    {
        return $this->hasMany(AttestationTemplate::class);
    }

    /**
     * Get the Head of Department for this department.
     */
    public function hod(): ?User
    {
        return $this->users()->where('role', 'hod')->first();
    }
}
