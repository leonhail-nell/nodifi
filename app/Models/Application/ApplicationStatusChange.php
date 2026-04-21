<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['out_of', 'into'])]
class ApplicationStatusChange extends Model
{
    public const null UPDATED_AT = null;

    /**
     * @return BelongsTo<Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    protected function casts(): array
    {
        return [
            'out_of' => ApplicationStatus::class,
            'into' => ApplicationStatus::class,
        ];
    }
}
