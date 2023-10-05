<?php

declare(strict_types=1);

namespace App\Nodifi\Abr\Responses;

use Saloon\Contracts\Response;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Vyuldashev\XmlToArray\XmlToArray;

abstract class SearchApiResponse extends Data
{
    public DataCollection $results;

    abstract public static function fromAbr(Response $response): SearchApiResponse;

    protected static function extractResults(Response $response, string $key): array
    {
        $results = XmlToArray::convert(
            preg_replace("/>[\\s\r\n]*</", '><', $response->xml()->response->asXML())
        );

        return $results['response'][$key] ?? [];
    }

    protected static function normaliseToArray(array $entity, string $key): array
    {
        return array_of_arrays(collect()->mergeWhen(isset($entity[$key]), $entity[$key] ?? [])->all());
    }
}
