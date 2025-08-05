<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Insights\Enums\Insight;
use App\Models\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read string $display_name
 */
class InsightsInteractionPrompt extends Model
{
    /** @use HasFactory<\Database\Factories\Application\InsightsInteractionPromptFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'string',
        'insight' => Insight::class,
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public static function defaultForInsight(Insight $insight): InsightsInteractionPrompt
    {
        return self::query()
            ->insight($insight)
            ->orderByDesc('version')
            ->firstOrFail();
    }

    public function scopeInsight(Builder $query, Insight $insight): void
    {
        $query->where('insight', $insight);
    }

    protected function displayName(): Attribute
    {
        return Attribute::get(fn () => vsprintf('%s - (v%s)', [
            $this->name,
            $this->version,
        ]));
    }
}
