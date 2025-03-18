<?php

declare(strict_types=1);

namespace App\MyCRM\Concerns;

use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Mapping\Factory\ClassMetadataFactory;
use Symfony\Component\Serializer\Mapping\Loader\AttributeLoader;
use Symfony\Component\Serializer\NameConverter\MetadataAwareNameConverter;
use Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Serializer\Normalizer\ObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

trait SerialisesData
{
    /**
     * @return array<string, mixed>
     */
    protected function normalise(mixed $data, string $format = 'json'): array
    {
        $metadataFactory = new ClassMetadataFactory(new AttributeLoader());
        $nameConverter = new MetadataAwareNameConverter($metadataFactory);

        return (new Serializer(
            normalizers: [
                new BackedEnumNormalizer(),
                new DateTimeNormalizer([
                    DateTimeNormalizer::FORMAT_KEY => 'Y-m-d\TH:i:s.v\Z',
                ]),
                new ObjectNormalizer($metadataFactory, $nameConverter),
            ],
            encoders: [
                new JsonEncoder(),
            ],
        ))->normalize($data, $format);
    }
}
