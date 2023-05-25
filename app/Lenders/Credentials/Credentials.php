<?php

declare(strict_types=1);

namespace App\Lenders\Credentials;

use App\Lenders\Credentials\Concerns\SecuresCredentials;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Lenders\Credentials\Testers\CredentialsTester;
use App\Lenders\Credentials\Testers\NullCredentialsTester;
use App\Lenders\Integrations\MoneyPlace\Credentials\Secured as MoneyPlaceSecured;
use App\Lenders\Integrations\MoneyPlace\Credentials\Unsecured as MoneyPlaceUnsecured;
use App\Lenders\Integrations\Morris\Credentials\Secured as MorrisSecured;
use App\Lenders\Integrations\NowFinance\Credentials\Unsecured as NowFinanceUnsecured;
use App\Lenders\Integrations\Pepper\Credentials\Consumer\Secured as PepperSecured;
use App\Lenders\Integrations\Plenti\Credentials\Secured as PlentiSecured;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured as PlentiUnsecured;
use App\Lenders\Integrations\SimpleKyc\Credentials\SimpleKyc;
use App\Lenders\Integrations\SocietyOne\Credentials\Unsecured as SocietyOneUnsecured;
use App\Lenders\Integrations\Wisr\Credentials\Secured as WisrSecured;
use App\Lenders\Integrations\Wisr\Credentials\Unsecured as WisrUnsecured;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Values\ApplicationTarget;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;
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
     * @var  array<string, mixed>
     */
    private array $credentials;

    /**
     * The defaults array is responsible for mapping the lender
     * quote algorithm slug to the correct credentials class.
     *
     * @var  array<string, class-string>
     */
    private static array $defaults = [
        MorrisSecured::LENDER_QUOTE_ALGORITHM => MorrisSecured::class,
        NowFinanceUnsecured::LENDER_QUOTE_ALGORITHM => NowFinanceUnsecured::class,
        PepperSecured::LENDER_QUOTE_ALGORITHM => PepperSecured::class,
        PlentiSecured::LENDER_QUOTE_ALGORITHM => PlentiSecured::class,
        PlentiUnsecured::LENDER_QUOTE_ALGORITHM => PlentiUnsecured::class,
        SocietyOneUnsecured::LENDER_QUOTE_ALGORITHM => SocietyOneUnsecured::class,
        WisrSecured::LENDER_QUOTE_ALGORITHM => WisrSecured::class,
        WisrUnsecured::LENDER_QUOTE_ALGORITHM => WisrUnsecured::class,
        MoneyPlaceSecured::LENDER_QUOTE_ALGORITHM => MoneyPlaceSecured::class,
        MoneyPlaceUnsecured::LENDER_QUOTE_ALGORITHM => MoneyPlaceUnsecured::class,
    ];

    abstract public static function default(): self;

    abstract public static function rules(): array;

    public function __construct(array $credentials = [])
    {
        Validator::validate($credentials, static::rules());

        $this->setCredentials($credentials);
    }

    /**
     * @param  \App\Models\Application\LenderQuoteAlgorithm|string  $lenderQuoteAlgorithm
     *
     * @throws \App\Lenders\Credentials\Exceptions\CredentialsException
     */
    public static function defaultFor($lenderQuoteAlgorithm): self
    {
        $slug = $lenderQuoteAlgorithm instanceof LenderQuoteAlgorithm
            ? $lenderQuoteAlgorithm->slug
            : $lenderQuoteAlgorithm;

        throw_if(
            is_null($class = static::$defaults[$slug] ?? null),
            CredentialsException::noDefaults($slug)
        );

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
        if ($application->target?->equals(ApplicationTarget::assister()) ?: false) {
            return static::forAssisterApplication($application);
        }

        return static::forLenderApplication($application);
    }

    /**
     * @return class-string
     *
     * @throws \App\Lenders\Credentials\Exceptions\CredentialsException
     */
    public static function forConnectorType(ConnectorType $connectorType): string
    {
        return match ($connectorType->slug) {
            ConnectorType::MORRIS_SECURED => MorrisSecured::class,
            ConnectorType::NOW_FINANCE_UNSECURED => NowFinanceUnsecured::class,
            ConnectorType::PEPPER_SECURED => PepperSecured::class,
            ConnectorType::PLENTI_SECURED => PlentiSecured::class,
            ConnectorType::PLENTI_UNSECURED => PlentiUnsecured::class,
            ConnectorType::SOCIETY_ONE_UNSECURED => SocietyOneUnsecured::class,
            ConnectorType::WISR_SECURED => WisrSecured::class,
            ConnectorType::WISR_UNSECURED => WisrUnsecured::class,
            ConnectorType::SIMPLE_KYC => SimpleKyc::class,
            ConnectorType::MONEY_PLACE_SECURED => MoneyPlaceSecured::class,
            ConnectorType::MONEY_PLACE_UNSECURED => MoneyPlaceUnsecured::class,
            default => throw CredentialsException::unhandledConnectorType($connectorType)
        };
    }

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

    /**
     * @throws \App\Lenders\Credentials\Exceptions\CredentialsException
     */
    private static function forAssisterApplication(Application $application): self
    {
        throw_if(
            is_null($application->selectionLenderQuoteAlgorithm()),
            CredentialsException::noLenderQuoteAlgorithm()
        );

        return $application->creditOfficer?->ownedConnectors
            ->first(function (Connector $connector) use ($application) {
                return $connector->active === true
                    && $connector->type->is($application->selectionLenderQuoteAlgorithm()->lenderSubmissionConnectorType);
            })->settings ?? static::defaultFor($application->selectionLenderQuoteAlgorithm()->slug);
    }

    /**
     * @throws \App\Lenders\Credentials\Exceptions\CredentialsException
     */
    private static function forLenderApplication(Application $application): self
    {
        $application->load('loan.selectedLenderQuoteAlgorithm.lenderSubmissionConnectorType');

        throw_if(
            is_null($application->loan->selectedLenderQuoteAlgorithm),
            CredentialsException::noLenderQuoteAlgorithm()
        );

        throw_if(
            is_null($application->loan->selectedLenderQuoteAlgorithm->lenderSubmissionConnectorType),
            CredentialsException::noAssociatedConnectorType()
        );

        $connector = $application
            ->owner
            ->ownedConnectors
            ->first(function (Connector $connector) use ($application) {
                return $connector->active === true
                    && $connector->type->is($application->selectionLenderQuoteAlgorithm()->lenderSubmissionConnectorType);
            });

        throw_if(
            is_null($connector),
            CredentialsException::noActiveCredentials()
        );

        return $connector->settings;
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

    public static function forApplicationQuote(Application $application, ConnectorType $connectorType): self
    {
        return $application->userConnector?->ownedConnectors->first(function (Connector $connector) use ($connectorType) {
            return $connector->active === true
                && $connector->type->is($connectorType);
        })->settings ?? call_user_func([Credentials::forConnectorType($connectorType), 'default']);
    }
}
