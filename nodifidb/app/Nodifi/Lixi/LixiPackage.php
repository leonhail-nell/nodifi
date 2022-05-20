<?php

namespace App\Nodifi\Lixi;

use App\Nodifi\Lixi\Resources\Package;
use App\Nodifi\Lixi\Resources\Package\Content\Application;
use Illuminate\Support\Str;

class LixiPackage
{
    public Package $package;

    public array $payload;

    public function __construct(array $payload)
    {
        $this->payload = $this->normalise($payload);

        $this->package = new Package(
            data_get($this->payload, 'package')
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

    protected function normalise(array $payload): array
    {
        $result = [];

        foreach ($payload as $key => $value) {
            if (is_array($value)) {
                $value = $this->normalise($value);
            }

            if (Str::startsWith($key, '@')) {
                $key = Str::after($key, '@');
            }

            if ($key === '$') {
                $key = 'text';
            }

            if ($this->shouldFormatKey($key)) {
                $key = Str::camel($key);
            }

            $result[$key] = $value;
        }

        return $result;
    }

    /**
     * Not all package keys should be converted to camel case.
     */
    protected function shouldFormatKey(string $key): bool
    {
        if (Str::upper(Str::limit($key, 2, '')) === Str::limit($key, 2, '')) {
            return false;
        }

        if (Str::startsWith('x_', $key)) {
            return false;
        }

        return true;
    }
}
