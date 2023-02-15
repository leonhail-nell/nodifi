<?php

namespace App\Nodifi\Lenders\DataTransferObjects;

use App\Lenders\SocietyOne\DataTransferObjects\RunQuoteResponse as SocietyOneRunQuoteResponse;
use App\Nodifi\Lenders\DataTransferObjects\RunQuote\ActualPayment;
use App\Nodifi\Lenders\DataTransferObjects\RunQuote\Variables;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

/**
 * @method static \App\Nodifi\Lenders\DataTransferObjects\RunQuote\NowFinance fromNowFinance(array $parameters = []) Return a NowFinance RunQuoteResponse
 * @method static \App\Nodifi\Lenders\DataTransferObjects\RunQuote\Plenti fromPlenti(array $parameters = []) Return a Plenti RunQuoteResponse
 * @method static \App\Lenders\SocietyOne\DataTransferObjects\RunQuoteResponse fromSocietyOne(array $parameters = []) Return a RunQuoteResponse RunQuoteResponse
 */
class RunQuoteResponse extends FlexibleDataTransferObject
{
    public ?string $name;

    public ?string $logoClass;

    /** @var string[] */
    public ?array $supportingDocs = [
        'Please check with lender.',
    ];

    public ?bool $quotable = false;

    public ?ActualPayment $actualPayment;

    public ?Variables $variables;

    public static function __callStatic($name, $arguments)
    {
        if (Str::of($name)->startsWith('from')) {
            $class = match (Str::of($name)->after('from')->__toString()) {
                'SocietyOne' => SocietyOneRunQuoteResponse::class,
                default => 'App\\Nodifi\\Lenders\\DataTransferObjects\\RunQuote\\'.Str::after($name, 'from')
            };

            return App::make($class, [
                'parameters' => $arguments[0] ?? [],
                'context' => $arguments[1] ?? [],
            ]);
        }
    }

    public function yearsToMonths(int $years): int
    {
        return $years * 12;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'logo-class' => $this->logoClass,
            'supporting-docs' => $this->supportingDocs,
            'quotable' => $this->quotable ? 'Yes' : 'No',
            'actual-payment' => $this->actualPayment ? $this->actualPayment->toArray() : null,
            'variables' => $this->variables ? $this->variables->toArray() : [],
        ];
    }
}
