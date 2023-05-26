<?php

namespace App\Lenders\DataTransferObjects;

use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Responses\RunQuote as MoneyPlaceRunQuoteResponse;
use App\Lenders\Integrations\NowFinance\DataTransferObjects\RunQuote as NowFinanceRunQuoteResponse;
use App\Lenders\Integrations\Plenti\DataTransferObjects\RunQuote as PlentiRunQuoteResponse;
use App\Lenders\Integrations\SocietyOne\DataTransferObjects\RunQuoteResponse as SocietyOneRunQuoteResponse;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

/**
 * @method static \App\Lenders\Integrations\NowFinance\DataTransferObjects\RunQuote fromNowFinance(array $parameters = []) Return a NowFinance RunQuoteResponse
 * @method static \App\Lenders\Integrations\Plenti\DataTransferObjects\RunQuote fromPlenti(array $parameters = [], array $context = []) Return a Plenti RunQuoteResponse
 * @method static \App\Lenders\Integrations\SocietyOne\DataTransferObjects\RunQuoteResponse fromSocietyOne(array $parameters = []) Return a RunQuoteResponse RunQuoteResponse
 * @method static \App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Responses\RunQuote fromMoneyPlace(array $parameters = []) Return a MoneyPlace RunQuoteResponse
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
                'NowFinance' => NowFinanceRunQuoteResponse::class,
                'Plenti' => PlentiRunQuoteResponse::class,
                'MoneyPlace' => MoneyPlaceRunQuoteResponse::class,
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
