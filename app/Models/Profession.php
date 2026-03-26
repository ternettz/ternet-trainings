<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'status'])]
class Profession extends Model
{
    use HasFactory;

    /**
     * Get the trainers for the profession.
     */
    public function trainers(): HasMany
    {
        return $this->hasMany(Trainer::class);
    }

    /**
     * Get the trainees for the profession.
     */
    public function trainees(): HasMany
    {
        return $this->hasMany(Trainee::class);
    }
}
