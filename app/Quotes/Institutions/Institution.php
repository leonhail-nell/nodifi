<?php

declare(strict_types=1);

namespace App\Quotes\Institutions;

use App\Quotes\Contracts\Institution as InstitutionContract;
use App\Quotes\Data\Input;
use App\Quotes\Models\QuoteLender;
use Illuminate\Support\Str;
use Illuminate\Support\Stringable;

abstract class Institution implements InstitutionContract
{
    protected QuoteLender $lender;

    public function __construct(
        protected Input $input,
    ) {
        $this->lender = QuoteLender::with('quoteLenderVariables')->where([
            'name' => $this->name(),
        ])->firstOrFail();
    }

    public static function name(): string
    {
        return Str::of(static::class)
            ->classBasename()
            ->when(
                fn (Stringable $value) => $value->exactly($value->upper()),
                fn (Stringable $value) => $value,
                fn (Stringable $value) => $value->headline(),
            )
            ->value();
    }
}
