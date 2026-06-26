<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'status',
        'sort_order',
        'user_id',
        'description',
        'created_by',
        'updated_by',
        'is_active',
        'is_best_selling',
        'is_men',
        'is_women',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_best_selling' => 'boolean',
        'is_men' => 'boolean',
        'is_women' => 'boolean',
    ];

    /**
     * Scope for active categories.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get products in this category.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get the user who created the category.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
