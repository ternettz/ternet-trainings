<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class Institution extends Model
{
    use HasFactory;

    /**
     * Get the trainees linked to the institution.
     */
    public function trainees(): HasMany
    {
        return $this->hasMany(Trainee::class);
    }
}
