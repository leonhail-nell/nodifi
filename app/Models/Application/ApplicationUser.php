<?php

declare(strict_types=1);

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ApplicationUser extends Pivot
{
    public $timestamps = true;

    public function person()
    {
        return $this->belongsTo(Person::class, 'people_id');
    }
}
