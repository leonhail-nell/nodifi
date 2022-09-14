<?php

namespace App\Nodifi\Lenders\Credentials;

use App\Models\Application\Connector;
use App\Models\Application\ConnectorType;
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

    private array $credentials;

    private static array $types = [
        ConnectorType::NOW_FINANCE => NowFinance::class,
        ConnectorType::PLENTI_ASSET => Plenti\Asset::class,
        ConnectorType::PLENTI_PERSONAL => Plenti\Personal::class,
        ConnectorType::SOCIETY_ONE => SocietyOne::class,
    ];

    protected function __construct(array $credentials = [])
    {
        Validator::validate($credentials, $this->rules());

        // Remap the credential keys such that they can be accessed with the magic __get
        $this->credentials = collect($credentials)->mapWithKeys(fn ($value, $key) => [
            Str::replaceArray('-', ['_'], $key) => $value,
        ])->toArray();
    }

    public static function fromConnector(Connector $connector): self
    {
        throw_if(
            is_null($connector->type),
            new InvalidArgumentException('The connector does not have an associated type')
        );

        throw_if(
            is_null($class = static::$types[$connector->type->slug] ?? null),
            new InvalidArgumentException(
                "There is no credential for `{$connector->type->slug}`."
            )
        );

        return call_user_func_array([$class, 'make'], [$connector->settings]);
    }

    abstract public function rules(): array;

    public function __get($name)
    {
        return $this->credentials[$name] ?? null;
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
}
