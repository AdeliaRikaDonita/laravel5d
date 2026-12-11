<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $fillable = [
        'category_id', 'name', 'age', 'gender',
        'description', 'image', 'status',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function adoptions()
    {
        return $this->hasMany(Adoption::class);
    }
}