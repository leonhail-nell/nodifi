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

            if (! Str::startsWith($key, $this->safeKeyPrefixes())) {
                $key = Str::camel($key);
            }

            $result[$key] = $value;
        }

        return $result;
    }

    /**
     * Not all package keys should be converted to camel case.
     */
    protected function safeKeyPrefixes(): array
    {
        return [
            'ABN',
            'ABS',
            'ACN',
            'AFSL',
            'ANZ',
            'ATO',
            'AUD',
            'BSB',
            'CRM',
            'DSR',
            'DTI',
            'DX',
            'EFTPOS',
            'GICS',
            'GNAF',
            'GST',
            'IT',
            'LGA',
            'LIXI',
            'LMI',
            'LOS',
            'LVR',
            'NCCP',
            'NSR',
            'NZ',
            'OECD',
            'PAYG',
            'POA',
            'POBox',
            'PPSR',
            'RBA',
            'SMSF',
            'TBA',
            'TIN',
            'XPath',
            'x_',
        ];
    }
}
