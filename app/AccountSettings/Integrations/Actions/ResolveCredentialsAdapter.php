<?php

declare(strict_types=1);

namespace App\AccountSettings\Integrations\Actions;

use App\AccountSettings\Integrations\Contracts\AdaptsCredentials;
use App\AccountSettings\Integrations\CredentialsAdapters\DefaultCredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\FinanceOneCredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\Money3CredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\MoneyPlaceCredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\WestpacCredentialsAdapter;
use App\AccountSettings\Integrations\CredentialsAdapters\WisrCredentialsAdapter;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Lenders\Integrations\FinanceOne\Credentials\FinanceOne;
use App\Lenders\Integrations\Money3\Credentials\Money3;
use App\Lenders\Integrations\MoneyPlace\Credentials\MoneyPlace;
use App\Lenders\Integrations\Morris\Credentials\Morris;
use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Lenders\Integrations\Pepper\Credentials\Pepper;
use App\Lenders\Integrations\Plenti\Credentials as Plenti;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Lenders\Integrations\Westpac\Credentials\Westpac;
use App\Lenders\Integrations\Wisr\Credentials\Wisr;

final readonly class ResolveCredentialsAdapter
{
    public function __construct(
        private WisrCredentialsAdapter $wisrAdapter,
        private WestpacCredentialsAdapter $westpacAdapter,
        private FinanceOneCredentialsAdapter $financeOneAdapter,
        private Money3CredentialsAdapter $money3Adapter,
        private MoneyPlaceCredentialsAdapter $moneyPlaceAdapter,
        private DefaultCredentialsAdapter $defaultAdapter,
    ) {}

    /**
     * @param  class-string<\App\Lenders\Credentials\Credentials>  $class
     */
    public function __invoke(string $class): AdaptsCredentials
    {
        return match ($class) {
            Wisr::class => $this->wisrAdapter,
            Morris::class => $this->defaultAdapter,
            NowFinance::class => $this->defaultAdapter,
            Pepper::class => $this->defaultAdapter,
            Plenti\Secured::class => $this->defaultAdapter,
            Plenti\Unsecured::class => $this->defaultAdapter,
            SocietyOne::class => $this->defaultAdapter,
            MoneyPlace::class => $this->moneyPlaceAdapter,
            Money3::class => $this->money3Adapter,
            FinanceOne::class => $this->financeOneAdapter,
            Westpac::class => $this->westpacAdapter,
            default => throw CredentialsException::noAdapter($class),
        };
    }
}
