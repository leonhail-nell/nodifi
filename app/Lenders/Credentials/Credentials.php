<?php

declare(strict_types=1);

namespace App\Lenders\Credentials;

use App\Enums\ConnectorTypeFeature;
use App\Enums\LenderSlug;
use App\Lenders\Credentials\Concerns\SecuresCredentials;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Lenders\Credentials\Testers\CredentialsTester;
use App\Lenders\Credentials\Testers\NullCredentialsTester;
use App\Lenders\Integrations\FinanceOne\Credentials\FinanceOne;
use App\Lenders\Integrations\Macquarie\Credentials\Macquarie;
use App\Lenders\Integrations\Money3\Credentials\Money3;
use App\Lenders\Integrations\MoneyPlace\Credentials\MoneyPlace;
use App\Lenders\Integrations\Morris\Credentials\Morris;
use App\Lenders\Integrations\NowFinance\Credentials\NowFinance;
use App\Lenders\Integrations\Pepper\Credentials\Pepper;
use App\Lenders\Integrations\Plenti\Credentials\Secured as PlentiSecured;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SimpleKyc\Credentials\SimpleKyc;
use App\Lenders\Integrations\SocietyOne\Credentials\SocietyOne;
use App\Lenders\Integrations\Westpac\Credentials\Westpac;
use App\Lenders\Integrations\Wisr\Credentials\Wisr;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\User;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Stringable;

abstract class Credentials implements Arrayable, Jsonable, Stringable
{
    use Makeable;
    use SecuresCredentials;

    /**
     * The credentials passed through the class constructor are stored for internal use.
     *
     * @internal
     *
     * @var array<string, mixed>
     */
    private array $credentials;

    private static ?Connector $connector;

    public function __construct(array $credentials = [])
    {
        Validator::validate($credentials, static::rules(), [], static::attributes());

        $this->setCredentials($credentials);
    }

    public static function attributes(): array
    {
        return [];
    }

    public static function getConnector(): ?Connector
    {
        return static::$connector;
    }

    /**
     * @throws \App\Lenders\Credentials\Exceptions\CredentialsException
     */
    public static function defaultFor(LenderSlug|string $lender, bool $secured = true): self
    {
        $lender = rescue(
            fn () => $lender instanceof LenderSlug ? $lender : LenderSlug::from($lender),
            fn () => throw CredentialsException::noDefaults($lender?->name ?? $lender)
        );

        $class = match ($lender) {
            LenderSlug::NowFinance => NowFinance::class,
            LenderSlug::Pepper => Pepper::class,
            LenderSlug::Plenti => $secured ? PlentiSecured::class : PlentiUnsecured::class,
            LenderSlug::SocietyOne => SocietyOne::class,
            LenderSlug::Wisr => Wisr::class,
            LenderSlug::MoneyPlace => MoneyPlace::class,
            LenderSlug::Money3 => Money3::class,
            LenderSlug::FinanceOne => FinanceOne::class,
            LenderSlug::Macquarie => Macquarie::class,
            LenderSlug::Westpac, LenderSlug::Capital => Westpac::class,
            default => throw CredentialsException::noDefaults($lender->name)
        };

        return call_user_func([$class, 'default']);
    }

    public static function describe(): string
    {
        return sprintf('Required credential values are: `%s`', implode('`, `', array_keys(static::rules())));
    }

    public static function fields(): array
    {
        return array_keys(static::rules());
    }

    public static function forApplication(Application $application): self
    {
        if ($application->target?->equals(ApplicationTarget::assister()) === true) {
            return static::forAssisterApplication($application);
        }

        return static::forLenderApplication($application);
    }

    public static function forApplicationAsUser(Application $application, ?User $user): self
    {
        if (is_null($user)) {
            return self::forApplication($application);
        }

        return self::credentialsForUser($user, $application)?->settings
            ?: self::forApplication($application);
    }

    /**
     * @return class-string<\App\Lenders\Credentials\Credentials>
     *
     * @throws \App\Lenders\Credentials\Exceptions\CredentialsException
     */
    public static function forConnectorType(ConnectorType $connectorType): string
    {
        return match ($connectorType->slug) {
            ConnectorType::MORRIS => Morris::class,
            ConnectorType::NOW_FINANCE => NowFinance::class,
            ConnectorType::PEPPER => Pepper::class,
            ConnectorType::PLENTI_SECURED => PlentiSecured::class,
            ConnectorType::PLENTI_UNSECURED => PlentiUnsecured::class,
            ConnectorType::SOCIETY_ONE => SocietyOne::class,
            ConnectorType::WISR => Wisr::class,
            ConnectorType::SIMPLE_KYC => SimpleKyc::class,
            ConnectorType::MONEY_PLACE => MoneyPlace::class,
            ConnectorType::MONEY3 => Money3::class,
            ConnectorType::FINANCE_ONE => FinanceOne::class,
            ConnectorType::MACQUARIE => Macquarie::class,
            ConnectorType::WESTPAC => Westpac::class,
            ConnectorType::CAPITAL => Westpac::class,
            default => throw CredentialsException::unhandledConnectorType($connectorType)
        };
    }

    public static function forApplicationQuote(Application $application, ConnectorType $connectorType): self
    {
        return $application->userConnector?->ownedConnectors
            ->first(fn (Connector $connector) => $connector->type->is($connectorType))
            ->settings ?? call_user_func([Credentials::forConnectorType($connectorType), 'default']);
    }

    /**
     * @throws \App\Lenders\Credentials\Exceptions\CredentialsException
     */
    private static function forAssisterApplication(Application $application): self
    {
        $application->load('creditOfficer.ownedConnectors', 'loan.actualLender');

        if ($application->creditOfficer && static::credentialsForUser($application->creditOfficer, $application)) {
            return static::$connector->settings;
        }

        throw_if(
            is_null($application->loan->actualLender),
            CredentialsException::noLenderSelected(),
        );

        return static::defaultFor($application->loan->actualLender->slug, $application->loan->isSecured());
    }

    /**
     * @throws \App\Lenders\Credentials\Exceptions\CredentialsException
     */
    private static function forLenderApplication(Application $application): self
    {
        throw_if(
            is_null($application->owner),
            CredentialsException::noApplicationOwner()
        );

        throw_if(
            is_null(static::credentialsForUser($application->owner, $application)),
            CredentialsException::noActiveCredentials()
        );

        return static::$connector->settings;
    }

    private static function credentialsForUser(User $user, Application $application): ?Connector
    {
        $user->load('ownedConnectors.type.lender');
        $application->load('loan.actualLender');

        throw_if(
            is_null($application->loan->actualLender),
            CredentialsException::noLenderSelected(),
        );

        throw_if(
            is_null($features = ConnectorTypeFeature::fromApplication($application)),
            CredentialsException::noSupportedConnectors(),
        );

        return static::$connector = $user->ownedConnectors
            ->reject(fn (Connector $connector) => is_null($connector->type->lender))
            ?->first(fn (Connector $connector) => $connector->type->lender->is($application->loan->actualLender) && $connector->type->supports($features));
    }

    abstract public static function default(): self;

    abstract public static function rules(): array;

    public function makeTester(): CredentialsTester
    {
        return new NullCredentialsTester();
    }

    public function toArray()
    {
        return $this->credentials;
    }

    public function toJson($options = 0)
    {
        return json_encode($this->toArray(), $options);
    }

    protected function resolveInteger(array $credentials, string $key): string|int|null
    {
        $value = Arr::get($credentials, $key);

        return match (true) {
            blank($value) => null,
            is_numeric($value) => (int) $value,
            default => $value,
        };
    }

    /**
     * @throws \App\Lenders\Credentials\Exceptions\CredentialsException
     */
    private function setCredentials(array $credentials)
    {
        $this->credentials = collect($credentials)
            // Remap the credential keys such that they can be accessed with the magic __get
            ->mapWithKeys(fn ($value, $key) => [
                Str::replaceArray('-', ['_'], $key) => $value,
            ])
            ->each(function ($value, $name) {
                // Map the credentials to properties defined on the class.
                // This allows for typed-property access to real values.
                $name = Str::camel($name);

                // Throw to prompt developers to ensure that keys being passed via
                // the constructor ar also be set as protected class properties.
                throw_unless(
                    property_exists($this, $name),
                    CredentialsException::undefinedProperty($name, static::class)
                );

                $this->{$name} = $value;
            })
            ->toArray();
    }

    /**
     * @throws \App\Lenders\Credentials\Exceptions\CredentialsException
     */
    public function __get($name)
    {
        throw_unless(
            property_exists($this, $name),
            CredentialsException::undefinedProperty($name, static::class)
        );

        throw_if(
            $name === 'credentials',
            CredentialsException::noDirectAccess()
        );

        return $this->{$name};
    }

    /**
     * @throws \App\Lenders\Credentials\Exceptions\CredentialsException
     */
    public function __set($name, $value)
    {
        throw CredentialsException::noDynamicProperties();
    }

    /**
     * When serializing a credentials object, the only property we need to
     * return is the credentials array, which is used when unserializing.
     */
    public function __serialize(): array
    {
        return [
            'credentials' => $this->credentials,
        ];
    }

    /**
     * When unserializing a credentials object, we need to set the credentials
     * array and the corresponding private counterparts for readonly access.
     */
    public function __unserialize(array $data): void
    {
        $this->setCredentials($data['credentials']);
    }

    public function __toString(): string
    {
        return $this->lock();
    }
}
