<?php

declare(strict_types=1);

namespace App\Autograb\Models;

use App\Autograb\Enums\AutograbRequestType;
use App\Models\Model;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AutograbApiLog extends Model
{
    use HasSnowflakes;

    protected $fillable = [
        'user_id',
        'type',
        'request_data',
        'response_data',
    ];

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'user_id' => 'string',
            'type' => AutograbRequestType::class,
            'request_data' => 'array',
            'response_data' => 'array',
        ];
    }
}
