<?php

namespace App\Nodifi\Lenders\Credentials;

use App\Models\Application\Application;
use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Models\Concerns\EncryptedTenantString;
use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Lenders\Credentials\Exceptions\CredentialsException;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Stringable;

abstract class Credentials implements Arrayable, Jsonable, Stringable
{
    use EncryptedTenantString;
    use Makeable;

    /**
     * The credentials passed through the class constructor are stored for internal use.
     *
     * @internal
     * @var  array<string, mixed>
     */
    private array $credentials;

    /**
     * The types array is responsible for mapping the connector
     * type strings to their corresponding credentials class.
     *
     * @var  array<string, class-string>
     */
    private static array $types = [
        ConnectorType::NOW_FINANCE => NowFinance::class,
        ConnectorType::PLENTI_ASSET => Plenti\Asset::class,
        ConnectorType::PLENTI_PERSONAL => Plenti\Personal::class,
        ConnectorType::SOCIETY_ONE => SocietyOne::class,
    ];

    abstract public static function default(): self;

    abstract public function rules(): array;

    public function __construct(array $credentials = [])
    {
        Validator::validate($credentials, $this->rules());

        $this->setCredentials($credentials);
    }

    /**
     * @param  \App\Models\Application\LenderQuoteAlgorithm|string  $lenderQuoteAlgorithm
     *
     * @throws \App\Nodifi\Lenders\Credentials\Exceptions\CredentialsException
     */
    public static function defaultFor($lenderQuoteAlgorithm): self
    {
        $lenderQuoteAlgorithmSlug = $lenderQuoteAlgorithm instanceof $lenderQuoteAlgorithm
            ? $lenderQuoteAlgorithm->slug
            : $lenderQuoteAlgorithm;

        $slug = ConnectorType::query()
            ->where('lender_quote_algorithm_slug', $lenderQuoteAlgorithmSlug)
            ->value('slug');

        throw_if(
            is_null($class = static::$types[$slug] ?? null),
            CredentialsException::noDefaults($lenderQuoteAlgorithmSlug)
        );

        return call_user_func([$class, 'default']);
    }

    /**
     * @throws \App\Nodifi\Lenders\Credentials\Exceptions\CredentialsException
     */
    public static function fromConnector(Connector $connector): self
    {
        throw_if(
            is_null($connector->type),
            CredentialsException::unassociatedType()
        );

        $class = static::$types[$connector->type->slug] ?? null;

        throw_if(
            is_null($class),
            CredentialsException::unhandledType($connector->type)
        );

        return call_user_func_array([$class, 'make'], [$connector->settings]);
    }

    public static function forApplication(Application $application): self
    {
        if (optional($application->target)->isAssister()) {
            return static::forAssisterApplication($application);
        }

        return static::forLenderApplication($application);
    }

    private static function forAssisterApplication(Application $application): self
    {
        return static::defaultFor($application->loan->selected_lender_quote_algorithm_slug);
    }

    /**
     * @throws \App\Nodifi\Lenders\Credentials\Exceptions\CredentialsException
     */
    private static function forLenderApplication(Application $application): self
    {
        $connector = $application
            ->owner
            ->ownedConnectors
            ->first(function (Connector $connector) use ($application) {
                return $connector->active === true
                    && $connector->type->lender_quote_algorithm_slug === $application->loan->selected_lender_quote_algorithm_slug;
            });

        throw_if(
            is_null($connector),
            CredentialsException::noActiveCredentials()
        );

        return $connector->credentials();
    }

    /**
     * @throws \App\Nodifi\Lenders\Credentials\Exceptions\CredentialsException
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
     * @throws \App\Nodifi\Lenders\Credentials\Exceptions\CredentialsException
     */
    public function __set($name, $value)
    {
        throw CredentialsException::noDynamicProperties();
    }

    public function toArray()
    {
        return $this->credentials;
    }

    public function toJson($options = 0)
    {
        return json_encode($this->toArray(), $options);
    }

    public function __toString(): string
    {
        return $this->setEncryptedString($this->toJson());
    }

    /**
     * @throws \App\Nodifi\Lenders\Credentials\Exceptions\CredentialsException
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
