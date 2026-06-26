<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'img_url',
        'redirect_type',
        'redirect_id',
        'redirect_url',
        'position',
        'start_date',
        'end_date',
        'status',
        'display_order',
    ];

    /**
     * Scope a query to only include active banners within date ranges.
     */
    public function scopeActive($query)
    {
        $today = now()->toDateString();
        
        return $query->where('status', 'active')
            ->where(function ($q) use ($today) {
                $q->whereNull('start_date')
                  ->orWhere('start_date', '<=', $today);
            })
            ->where(function ($q) use ($today) {
                $q->whereNull('end_date')
                  ->orWhere('end_date', '>=', $today);
            });
    }
}
