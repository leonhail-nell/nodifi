<?php

declare(strict_types=1);

namespace App\DataTransferObjects\Kyc;

use App\Nodifi\Enum\Kyc\Source;
use App\Nodifi\SimpleKyc\Verify\Resources\SearchMatch;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Spatie\DataTransferObject\DataTransferObject;

class SearchResult extends DataTransferObject
{
    public string $id;

    public Entity $entity;

    public string $abn;

    public string $acn;

    public Source $source;

    public Status $status;

    private function __construct(array $parameters = [])
    {
        parent::__construct($parameters);
    }

    public static function fromProvider($match): self
    {
        return match (true) {
            $match instanceof SearchMatch => static::fromSimpleKyc($match),
            default => throw new InvalidArgumentException('Unknown KYC search provider.'),
        };
    }

    public static function fromSimpleKyc(SearchMatch $match): self
    {
        return new static([
            'id' => $match->searchId,
            'entity' => [
                'name' => $match->entityName,
                'type' => $match->entityType,
            ],
            'abn' => Str::of($match->bn)->replace(' ', '')->toString(),
            'acn' => Str::of($match->cn)->replace(' ', '')->toString(),
            'source' => Source::SimpleKyc,
            'status' => [
                'source' => $match->status->type,
                'value' => $match->status->value,
            ],
        ]);
    }

    public function toArray(): array
    {
        return array_merge(parent::toArray(), [
            'source' => $this->source->value,
        ]);
    }
}
