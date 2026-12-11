<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Pet extends Model
{
    protected $fillable = [
        'category_id', 'name', 'age', 'gender',
        'description', 'image', 'price', 'status',
    ];

    protected static function booted(): void
    {
        static::deleting(function (Pet $pet) {
            if ($pet->image) {
                Storage::disk('public')->delete($pet->image);
            }

            $pet->adoptions()->with('payment')->get()->each(function ($adoption) {
                if ($adoption->payment && $adoption->payment->proof) {
                    Storage::disk('public')->delete($adoption->payment->proof);
                }
            });
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function adoptions()
    {
        return $this->hasMany(Adoption::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }
}