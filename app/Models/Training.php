<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

#[Fillable(['training_category_id', 'name', 'slug', 'start_date', 'end_date', 'description', 'status'])]
class Training extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saving(function (self $training): void {
            if ($training->isDirty('name') || blank($training->slug)) {
                $training->slug = static::generateUniqueSlug($training->name, $training->id);
            }
        });
    }

    /**
     * Use slug for route model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the category for the training.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(TrainingCategory::class, 'training_category_id');
    }

    /**
     * Get trainers assigned to the training.
     */
    public function trainers(): BelongsToMany
    {
        return $this->belongsToMany(Trainer::class, 'training_trainer')->withTimestamps();
    }

    /**
     * Get trainees registered to the training.
     */
    public function trainees(): BelongsToMany
    {
        return $this->belongsToMany(Trainee::class, 'training_trainee')->withTimestamps();
    }

    protected static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug !== '' ? $baseSlug : 'training';
        $originalSlug = $slug;
        $counter = 2;

        while (static::query()
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = $originalSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
