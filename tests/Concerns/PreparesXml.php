<?php

namespace Tests\Concerns;

use Illuminate\Support\Arr;
use Spatie\ArrayToXml\ArrayToXml;

trait PreparesXml
{
    public function xmlWithoutUniqueIdentifiers(
        array $actual,
        ?string $identifier = 'UniqueID',
        ?string $rootElement = '',
    ): string {
        return (new ArrayToXml(Arr::forgetRecursive($actual, $identifier), $rootElement))
            ->dropXmlDeclaration()
            ->prettify()
            ->toXml(LIBXML_NOEMPTYTAG);
    }

    /**
     * @param  string[]  $identifiers
     */
    public function xmlWithoutKeys(
        array $actual,
        array $identifiers,
        ?string $rootElement = '',
    ) {
        return (new ArrayToXml(Arr::forgetRecursive($actual, $identifiers), $rootElement))
            ->dropXmlDeclaration()
            ->prettify()
            ->toXml(LIBXML_NOEMPTYTAG);
    }
}
