<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\Crm;
use App\Enums\NotificationType;
use App\Enums\Platform;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * @property NotificationType $severity
 * @property Collection<array-key, Platform> $platforms
 * @property Collection<array-key, Crm> $crms
 * @property Carbon $start_date
 * @property Carbon|null $end_date
 */
class SystemNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'severity',
        'platforms',
        'crms',
        'start_date',
        'end_date',
    ];

    /** @param Builder<self> $query */
    public function scopeActive(Builder $query): void
    {
        $query->where('start_date', '<=', now())
            ->where(fn (Builder $q) => $q
                ->whereNull('end_date')
                ->orWhere('end_date', '>=', now())
            );
    }

    protected function casts(): array
    {
        return [
            'severity' => NotificationType::class,
            'platforms' => AsEnumCollection::class.':'.Platform::class,
            'crms' => AsEnumCollection::class.':'.Crm::class,
            'start_date' => 'datetime',
            'end_date' => 'datetime',
        ];
    }
}
