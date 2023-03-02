<?php

declare(strict_types=1);

namespace App\Lenders\Credentials;

use App\Lenders\Credentials\Concerns\SecuresCredentials;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Nodifi\Concerns\Makeable;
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
        \App\Lenders\Integrations\NowFinance\Credentials\Personal::LENDER_QUOTE_ALGORITHM => \App\Lenders\Integrations\NowFinance\Credentials\Personal::class,
        \App\Lenders\Integrations\Plenti\Credentials\Asset::LENDER_QUOTE_ALGORITHM => \App\Lenders\Integrations\Plenti\Credentials\Asset::class,
        \App\Lenders\Integrations\Plenti\Credentials\Personal::LENDER_QUOTE_ALGORITHM => \App\Lenders\Integrations\Plenti\Credentials\Personal::class,
        \App\Lenders\Integrations\SocietyOne\Credentials\Unsecured::LENDER_QUOTE_ALGORITHM => \App\Lenders\Integrations\SocietyOne\Credentials\Unsecured::class,
        \App\Lenders\Integrations\Wisr\Credentials\Secured::LENDER_QUOTE_ALGORITHM => \App\Lenders\Integrations\Wisr\Credentials\Secured::class,
        \App\Lenders\Integrations\Wisr\Credentials\Unsecured::LENDER_QUOTE_ALGORITHM => \App\Lenders\Integrations\Wisr\Credentials\Unsecured::class,
        \App\Lenders\Integrations\Morris\Credentials\Asset::LENDER_QUOTE_ALGORITHM => \App\Lenders\Integrations\Morris\Credentials\Asset::class,
        \App\Lenders\Integrations\Pepper\Credentials\Asset::LENDER_QUOTE_ALGORITHM => \App\Lenders\Integrations\Pepper\Credentials\Asset::class,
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
        if (optional($application->target)->isAssister()) {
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
            ConnectorType::NOW_FINANCE_PERSONAL => \App\Lenders\Integrations\NowFinance\Credentials\Personal::class,
            ConnectorType::PLENTI_ASSET => \App\Lenders\Integrations\Plenti\Credentials\Asset::class,
            ConnectorType::PLENTI_PERSONAL => \App\Lenders\Integrations\Plenti\Credentials\Personal::class,
            ConnectorType::SOCIETY_ONE_UNSECURED => \App\Lenders\Integrations\SocietyOne\Credentials\Unsecured::class,
            ConnectorType::PEPPER_ASSET => \App\Lenders\Integrations\Pepper\Credentials\Asset::class,
            ConnectorType::MORRIS_ASSET => \App\Lenders\Integrations\Morris\Credentials\Asset::class,
            ConnectorType::WISR_SECURED => \App\Lenders\Integrations\Wisr\Credentials\Asset::class,
            ConnectorType::WISR_UNSECURED => \App\Lenders\Integrations\Wisr\Credentials\Personal::class,
            default => throw CredentialsException::unhandledConnectorType($connectorType)
        };
    }

    public function toArray()
    {
        return $this->credentials;
    }

    public function toJson($options = 0)
    {
        return json_encode($this->toArray(), $options);
    }

    private static function forAssisterApplication(Application $application): self
    {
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
}
