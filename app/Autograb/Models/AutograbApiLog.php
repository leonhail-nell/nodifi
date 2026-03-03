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
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'user_id' => 'string',
        'type' => AutograbRequestType::class,
        'request_data' => 'array',
        'response_data' => 'array',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
