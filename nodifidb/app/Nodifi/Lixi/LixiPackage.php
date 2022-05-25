<?php

namespace App\Nodifi\Lixi;

use App\Nodifi\Lixi\Resources\Package;
use App\Nodifi\Lixi\Resources\Package\Content\Application;
use RecursiveArrayIterator;
use RecursiveIteratorIterator;

class LixiPackage
{
    public Package $package;

    public array $payload;

    private static $references;

    public function __construct(array $payload)
    {
        $this->payload = $payload;

        $this->package = new Package(
            data_get($this->payload, 'Package')
        );
    }

    public function application(): Application
    {
        return $this->package->content->application;
    }

    /**
     * @return \App\Nodifi\Lixi\Resources\Package\Attachment[]
     */
    public function attachments(): array
    {
        if (! $attachments = data_get($this->package, 'attachment')) {
            return [];
        }

        return $attachments;
    }

    /**
     * @return array<string, string>
     */
    public function references(): array
    {
        if (! isset(static::$references)) {
            $this->findReferences($this->package->content->toArray(), 'uniqueID');
        }

        return static::$references;
    }

    public function reference(string $reference): ?LixiDataTransferObject
    {
        return data_get($this->package->content, data_get($this->references(), "{$reference}.path"));
    }

    private function findReferences(array $haystack, string $needle): void
    {
        $recursor = new RecursiveIteratorIterator(
            new RecursiveArrayIterator($haystack)
        );

        foreach ($recursor as $key => $value) {
            if ($key === $needle) {
                $keys = [];

                for ($i = 0; $i < $recursor->getDepth(); $i++) {
                    $keys[] = $recursor->getSubIterator($i)->key();
                }

                if (! isset(static::$references[$value])) {
                    static::$references[$value] = [
                        'path' => implode('.', $keys),
                        'fam_resource' => null,
                    ];
                }
            }
        }
    }
}
