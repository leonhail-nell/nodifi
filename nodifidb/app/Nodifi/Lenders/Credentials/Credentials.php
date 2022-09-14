<?php

namespace App\Nodifi\Lenders\Credentials;

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
use App\Models\Application\LenderQuoteAlgorithm;
use App\Models\Concerns\EncryptedTenantString;
use App\Nodifi\Concerns\Makeable;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use InvalidArgumentException;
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

    /**
     * The defaults map is responsible for mapping lender quote algorithm slugs
     * to their corresponding credentials class, in order to resolve defaults.
     *
     * @var  array<string, class-string>
     */
    private static array $defaults = [
        'api-personal-now-finance' => NowFinance::class,
        'api-asset-plenti' => Plenti\Asset::class,
        'api-personal-plenti' => Plenti\Personal::class,
        'api-personal-society-one' => SocietyOne::class,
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
     */
    public static function defaultFor($lenderQuoteAlgorithm): self
    {
        $lenderQuoteAlgorithm = $lenderQuoteAlgorithm instanceof $lenderQuoteAlgorithm
            ? $lenderQuoteAlgorithm
            : LenderQuoteAlgorithm::make(['slug' => $lenderQuoteAlgorithm]);

        throw_if(
            is_null($class = static::$defaults[$lenderQuoteAlgorithm->slug] ?? null),
            new InvalidArgumentException(
                "There are no default credentials for `{$lenderQuoteAlgorithm->slug}`."
            )
        );

        return call_user_func([$class, 'default']);
    }

    public static function fromConnector(Connector $connector): self
    {
        throw_if(is_null($connector->type), new InvalidArgumentException(
            'The connector does not have an associated type'
        ));

        $class = static::$types[$connector->type->slug] ?? null;

        throw_if(is_null($class), new InvalidArgumentException(
            "There is no credential for `{$connector->type->slug}`."
        ));

        return call_user_func_array([$class, 'make'], [$connector->settings]);
    }

    public function __get($name)
    {
        throw_unless(property_exists($this, $name), new InvalidArgumentException(
            sprintf('The property `%s` does not exist on `%s`', $name, static::class)
        ));

        throw_if($name === 'credentials', new InvalidArgumentException(
            'Do not access lender credentials directly.'
        ));

        return $this->{$name};
    }

    public function __set($name, $value)
    {
        throw new InvalidArgumentException(
            'Setting of arbitrary credential properties is disallowed.'
        );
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
                throw_unless(property_exists($this, $name), new InvalidArgumentException(
                    sprintf('The property `%s` does not exist on `%s`', $name, static::class)
                ));

                $this->{$name} = $value;
            })
            ->toArray();
    }
}
