<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Equifax\Enums\ReportType;
use App\Equifax\Enums\Status;
use App\Models\Model;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EquifaxReport extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'string',
        'user_id' => 'string',
        'group_id' => 'string',
        'report_type' => ReportType::class,
        'description' => 'string',
        'status' => Status::class,
        'request' => 'encrypted',
        'response' => 'encrypted',
        'equifax_id' => 'string',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }
}
