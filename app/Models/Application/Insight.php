<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Insights\Data\AccountInsight;
use App\Insights\Data\AddressInsight;
use App\Insights\Data\CreditScoreInsight;
use App\Insights\Data\DriversLicenceInsight;
use App\Insights\Data\EmploymentInsight;
use App\Insights\Data\Insight as InsightData;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Date;

/**
 * @property-read  (\App\Models\Model&\App\Models\Application\Contracts\CanHaveInsights) $for
 */
class Insight extends Model
{
    /** @use HasFactory<\Database\Factories\Application\InsightFactory> */
    use HasFactory;

    use HasSnowflakes;
    use SoftDeletes;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'string',
        'for_id' => 'string',
        'data_source' => DataSource::class,
        'type' => InsightType::class,
        'is_hidden' => 'boolean',
        'is_applied' => 'boolean',
        'data' => InsightData::class,
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function for(): MorphTo
    {
        return $this->morphTo();
    }

    public function asAccount(): AccountInsight
    {
        return $this->data;
    }

    public function asAddress(): AddressInsight
    {
        return $this->data;
    }

    public function asCreditScore(): CreditScoreInsight
    {
        return $this->data;
    }

    public function asDriversLicence(): DriversLicenceInsight
    {
        return $this->data;
    }

    public function asEmployment(): EmploymentInsight
    {
        return $this->data;
    }

    protected function scopeHidden(Builder $query): Builder
    {
        return $query->where('is_hidden', true);
    }

    protected function scopeType(Builder $query, InsightType $type): Builder
    {
        return $query->where('type', $type);
    }

    protected function scopeDataSource(Builder $query, DataSource $dataSource): Builder
    {
        return $query->where('data_source', $dataSource);
    }

    /**
     * Exclude address insights where the lastReportedAt is older than 4 years
     */
    protected function scopeExcludeOldAddressInsights(Builder $query): Builder
    {
        return $query->where('type', '!=', InsightType::Address)
            ->orWhere('type', InsightType::Address)
            ->where(function (Builder $query) {
                $query->where('data->data->lastReportedAt', '>=', Date::now()->subYears(4)->format('Y-m-d'));
            });
    }
}
