<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['platform_name', 'search_queries', 'is_enabled', 'priority'])]
class SourceConfig extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'platform_name',
        'search_queries',
        'is_enabled',
        'priority',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected function casts(): array
    {
        return [
            'search_queries' => 'array',
            'is_enabled' => 'boolean',
        ];
    }

    /**
     * Get the health status for this source.
     */
    public function health(): HasOne
    {
        return $this->hasOne(ScrapingHealth::class, 'source', 'platform_name');
    }

    /**
     * Scope to get only enabled sources.
     */
    public function scopeEnabled($query)
    {
        return $query->where('is_enabled', true)->orderBy('priority', 'desc');
    }
}
