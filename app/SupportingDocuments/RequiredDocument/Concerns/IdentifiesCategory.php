<?php

namespace App\SupportingDocuments\RequiredDocument\Concerns;

use Illuminate\Support\Str;

trait IdentifiesCategory
{
    public function category(): string
    {
        return Str::of(self::class)->classBasename()->snake()->lower()->toString();
    }
}
