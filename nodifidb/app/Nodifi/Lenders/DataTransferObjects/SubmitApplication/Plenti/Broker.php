<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use App\Models\Application\Application;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\PlentiSubmitApplicationRequest;
use App\Nodifi\Money\Money;
use Illuminate\Support\Arr;

class Broker extends PlentiSubmitApplicationRequest
{
    public string $brokerEmail;

    public Money $brokerageAmount;

    public int $rateDiscount;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'brokerageAmount' => Money::make(Arr::get($parameters, 'brokerageAmount')),
        ]));
    }

    public static function fromModel(Application $application): self
    {
        $credentials = Credentials::forApplication($application);

        return new static([
            'brokerEmail' => $credentials->brokerEmail,
            'brokerageAmount' => data_get($application, 'loan.requested_broker_fee'),
            'rateDiscount' => (int) min(data_get($application, 'loan.customer_discount_rate'), 200),
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'brokerageAmount' => (string) $this->brokerageAmount->toInteger(),
            'rateDiscount' => (string) $this->rateDiscount,
        ]);
    }

    protected static function rules(): array
    {
        return [
            'brokerEmail' => [
                'email',
            ],
        ];
    }
}
