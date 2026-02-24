<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Crm\Individual;
use App\Models\Model;
use App\SMS\Enums\SmsStatus;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SmsMessage extends Model
{
    use HasFactory;
    use HasSnowflakes;

    /** @var list<string> */
    protected $fillable = [
        'message',
        'mobile_number',
        'status',
        'delivered_on',
        'external_id',
        'sms_from_name',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'individual_id' => 'string',
        'recipient_id' => 'string',
        'message' => 'string',
        'mobile_number' => 'string',
        'status' => SmsStatus::class,
        'external_id' => 'string',
        'sms_from_name' => 'string',
        'delivered_on' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Crm\Individual, $this>
     */
    public function individual(): BelongsTo
    {
        return $this->belongsTo(Individual::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Person, $this>
     */
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function scopeSending(Builder $query): void
    {
        $query->where('status', SmsStatus::Sending)
            ->whereNotNull('external_id');
    }
}
