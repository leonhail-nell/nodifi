<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Responses;

use App\Nodifi\Abr\Data\BusinessEntity;
use Saloon\Contracts\Response;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;

abstract class BusinessEntityResponse extends SearchApiResponse
{
    #[DataCollectionOf(BusinessEntity::class)]
    public DataCollection $results;

    public static function fromAbr(Response $response): self
    {
        $entity = static::prepare(
            static::extractResults($response, static::entity())
        );

        return static::from([
            'results' => [BusinessEntity::from($entity)],
        ]);
    }

    protected static function prepare(array $entity): array
    {
        $entity['ABN'] = static::normaliseToArray($entity, 'ABN');
        $entity['entityStatus'] = static::normaliseToArray($entity, 'entityStatus');
        $entity['goodsAndServicesTax'] = static::normaliseToArray($entity, 'goodsAndServicesTax');
        $entity['legalName'] = static::normaliseToArray($entity, 'legalName');
        $entity['mainName'] = static::normaliseToArray($entity, 'mainName');
        $entity['mainTradingName'] = static::normaliseToArray($entity, 'mainTradingName');
        $entity['otherTradingName'] = static::normaliseToArray($entity, 'otherTradingName');
        $entity['mainBusinessPhysicalAddress'] = static::normaliseToArray($entity, 'mainBusinessPhysicalAddress');
        $entity['businessName'] = static::normaliseToArray($entity, 'businessName');
        $entity['ACNCRegistration'] = static::normaliseToArray($entity, 'ACNCRegistration');

        return $entity;
    }

    abstract protected static function entity(): string;
}
