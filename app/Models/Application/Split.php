<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Split extends Model
{
    use CastsEnums;
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    protected $fillable = [
        'kind_id',
        'group_id',
        'split_percentage',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'kind_id' => 'string',
        'group_id' => 'string',
        'split_percentage' => 'integer',
    ];

    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }
}
