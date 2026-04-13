<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Application\Concerns\AttachesToPartTree;
use App\Nodifi\Enum\Kinds;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Trust extends Business
{
    use AttachesToPartTree;
    use HasSnowflakes;

    protected $table = 'businesses';

    protected $guarded = [
        'id',
        'kind_id',
    ];

    public static function boot()
    {
        parent::boot();

        static::saving(function (Trust $trust) {
            $trust->kind_id = (string) Kinds\Business::trust()->value;
        });
    }

    public static function booted()
    {
        static::addGlobalScope('trust', function (Builder $builder) {
            $builder->whereIn('kind_id', [
                Kinds\Business::trust()->value,
            ]);
        });
    }

    public function beneficiaries(): MorphMany
    {
        return $this->childParts()->where('kind_id', Kinds\Part::beneficialOwner());
    }

    public function trustees(): MorphMany
    {
        return $this->childParts()->where('kind_id', Kinds\Part::trustee());
    }

    public function getMorphClass()
    {
        return 'businesses';
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'application_id' => 'string',
        ];
    }
}
