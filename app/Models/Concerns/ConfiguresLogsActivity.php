<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Spatie\Activitylog\LogOptions;

trait ConfiguresLogsActivity
{
    public function getActivitylogOptions(): LogOptions
    {
        $model = strtolower(class_basename($this));

        return LogOptions::defaults()
            ->setDescriptionForEvent(fn (string $eventName) => "This {$model} has been {$eventName}")
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
