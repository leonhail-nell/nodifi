<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Credentials;

use App\Lenders\Credentials\Credentials;
use App\Rules\IntegerType;
use Illuminate\Support\Arr;

/**
 * @property-read  int  $brokerId
 * @property-read  int  $companyId
 * @property-read  string  $companyName
 * @property-read  string  $brokerFirstname
 * @property-read  string  $brokerLastname
 */
class Money3 extends Credentials
{
    protected int $brokerId;

    protected int $companyId;

    protected string $companyName;

    /**
     * Broker first name is optional
     */
    protected ?string $brokerFirstname;

    /**
     * Broker last name is optional
     */
    protected ?string $brokerLastname;

    public function __construct(array $credentials = [])
    {
        parent::__construct([
            'broker-id' => $this->resolveInteger($credentials, 'broker-id'),
            'broker-firstname' => Arr::get($credentials, 'broker-firstname'),
            'broker-lastname' => Arr::get($credentials, 'broker-lastname'),
            'company-id' => $this->resolveInteger($credentials, 'company-id'),
            'company-name' => Arr::get($credentials, 'company-name'),
        ]);
    }

    public static function attributes(): array
    {
        return [
            'broker-id' => 'Broker ID',
            'broker-firstname' => 'Broker First Name',
            'broker-lastname' => 'Broker Last Name',
            'company-id' => 'Company ID',
            'company-name' => 'Company Name',
        ];
    }

    public static function default(): self
    {
        return static::make(Arr::only(config('services.money-3'), [
            'broker-id',
            'broker-firstname',
            'broker-lastname',
            'company-id',
            'company-name',
        ]));
    }

    public static function rules(): array
    {
        return [
            'broker-id' => ['required', 'integer', new IntegerType()],
            'broker-firstname' => ['nullable'],
            'broker-lastname' => ['nullable'],
            'company-id' => ['required', 'integer', new IntegerType()],
            'company-name' => ['required'],
        ];
    }

    public function toArray()
    {
        return [
            'broker_id' => $this->brokerId,
            'broker_firstname' => $this->brokerFirstname,
            'broker_lastname' => $this->brokerLastname,
            'company_id' => $this->companyId,
            'company_name' => $this->companyName,
        ];
    }
}
