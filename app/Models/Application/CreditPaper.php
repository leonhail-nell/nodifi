<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Data\CreditPapers\CreditPaperReportData;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;

/**
 * @property \App\Data\CreditPapers\CreditPaperReportData $report_data
 * @property-read \App\Models\Application\Application $application
 * @property-read \DateTimeImmutable $created_at
 * @property-read \DateTimeImmutable $updated_at
 */
class CreditPaper extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    /** @var list<string> */
    protected $fillable = [
        'name',
        'report_uri',
        'report_data',
        'generated_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'user_id' => 'string',
        'application_id' => 'string',
        'report_data' => CreditPaperReportData::class,
        'generated_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::updating(function (CreditPaper $creditPaper) {
            // Record the user that last updated the model.
            if (filled($user = Auth::user())) {
                $creditPaper->user()->associate($user);
            }
        });
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isPublished(): bool
    {
        return filled($this->generated_at);
    }

    public function isDraft(): bool
    {
        return ! $this->isPublished();
    }

    public function completeWithReportUri(string $uri): void
    {
        $this->report_uri = $uri;
        $this->generated_at = Date::now();

        $this->save();
    }
}
