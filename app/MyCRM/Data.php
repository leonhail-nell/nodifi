<?php

declare(strict_types=1);

namespace App\MyCRM;

use App\MyCRM\Concerns\SerialisesData;
use Illuminate\Contracts\Support\Arrayable;
use RuntimeException;
use Saloon\Contracts\DataObjects\WithResponse;
use Saloon\Http\Response;
use Saloon\Traits\Responses\HasResponse;

/**
 * @implements Arrayable<string, mixed>
 */
abstract class Data implements Arrayable, WithResponse
{
    use HasResponse;
    use SerialisesData;

    /**
     * @param  array<string, mixed>  $parameters
     */
    public static function fromArray(array $parameters): static
    {
        throw new RuntimeException(sprintf('`fromArray` has not been implemented on `%s`', static::class));
    }

    public static function fromResponse(Response $response): static
    {
        return static::fromArray($response->json())->setResponse($response);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return $this->normalise($this);
    }

    /**
     * @param  array<array-key, mixed>  $array
     * @return array<string, mixed>
     */
    protected function parseArray(array $array): array
    {
        foreach ($array as $key => $value) {
            if ($value instanceof Arrayable) {
                $array[$key] = $this->parseArray($value->toArray());

                continue;
            }

            if (! is_array($value)) {
                continue;
            }

            $array[$key] = $this->parseArray($value);
        }

        return $array;
    }
}
