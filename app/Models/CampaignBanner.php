<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class CampaignBanner extends Model
{

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'is_active',
        'title',
        'promo_code',
        'starts_at',
        'ends_at',
        'background_color',
        'text_color',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    /**
     * The "booted" method of the model.
     *
     * Hooks into the model lifecycle to enforce the single active banner rule.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::saving(function (CampaignBanner $banner) {
            if ($banner->is_active) {
                $query = static::query()->where('is_active', true);
                
                // Exclude the current record if it already exists in the database
                if ($banner->exists) {
                    $query->where('id', '!=', $banner->id);
                }
                
                $query->update(['is_active' => false]);
            }
        });
    }

    /**
     * Scope a query to only include banners where the is_active flag is true.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include banners that are active AND currently running
     * based on their start and end dates.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRunning(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(function (Builder $q) {
                $q->whereNull('starts_at')
                  ->orWhere('starts_at', '<=', now());
            })
            ->where('ends_at', '>=', now());
    }
}