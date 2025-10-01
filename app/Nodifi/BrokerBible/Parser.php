<?php

namespace App\Nodifi\BrokerBible;

use App\Nodifi\BrokerBible\Parsers\CommercialFacility;
use App\Nodifi\BrokerBible\Parsers\LowDoc\Commercial as LowDocCommercial;
use App\Nodifi\BrokerBible\Parsers\OtherIncome\Consumer as ConsumerOtherIncome;
use App\Nodifi\BrokerBible\Parsers\Secured\Commercial as SecuredCommercial;
use App\Nodifi\BrokerBible\Parsers\Secured\Consumer as SecuredConsumer;
use App\Nodifi\BrokerBible\Parsers\SettlementGuides;
use App\Nodifi\BrokerBible\Parsers\Unsecured\Commercial as UnsecuredCommercial;
use App\Nodifi\BrokerBible\Parsers\Unsecured\Consumer as UnsecuredConsumer;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

abstract class Parser
{
    public const CONSUMER_SECURED = 'consumer-secured';

    public const CONSUMER_UNSECURED = 'consumer-unsecured';

    public const CONSUMER_OTHER_INCOME = 'consumer-other-income';

    public const COMMERCIAL_SECURED = 'commercial-secured';

    public const COMMERCIAL_UNSECURED = 'commercial-unsecured';

    public const COMMERCIAL_LOW_DOC = 'commercial-low-doc';

    public const COMMERCIAL_FACILITY = 'commercial-facility';

    public const string SETTLEMENT_GUIDES = 'settlement-guides';

    protected Collection $headers;

    protected string $path;

    protected static array $parsers = [
        self::CONSUMER_SECURED => SecuredConsumer::class,
        self::CONSUMER_UNSECURED => UnsecuredConsumer::class,
        self::CONSUMER_OTHER_INCOME => ConsumerOtherIncome::class,
        self::COMMERCIAL_SECURED => SecuredCommercial::class,
        self::COMMERCIAL_UNSECURED => UnsecuredCommercial::class,
        self::COMMERCIAL_LOW_DOC => LowDocCommercial::class,
        self::COMMERCIAL_FACILITY => CommercialFacility::class,
        self::SETTLEMENT_GUIDES => SettlementGuides::class,
    ];

    protected Collection $records;

    public function __construct(protected DocumentConfig $config)
    {
        $this->path = $this->config->path ?: Storage::disk('local')->path($this->config->filename());
        $this->records = collect();
    }

    public static function make(DocumentConfig $config): self
    {
        $parser = Arr::get(static::$parsers, $config->type, function () use ($config) {
            throw new InvalidArgumentException("Unknown broker bible parser `{$config->type}`");
        });

        return new $parser($config);
    }

    public static function validParsers(): array
    {
        return array_keys(static::$parsers);
    }

    abstract public function loanType(): string;

    public function facetLoanType(): string
    {
        return $this->loanType();
    }

    public function applicantType(): string
    {
        return class_basename(static::class);
    }

    public function source(): string
    {
        return 'Lender Policies';
    }

    public function getHeaders(): Collection
    {
        return collect($this->records->shift())
            ->map(fn ($value) => [
                'slug' => Str::slug(trim($value)),
                'label' => trim($value),
            ])
            ->pipe(fn (Collection $headers) => $headers->map(
                fn ($value, $key) => [
                    'slug' => blank($value['slug']) ? "{$headers[$key - 1]['slug']}-summary" : $value['slug'],
                    'name' => blank($value['slug']) ? null : $value['label'],
                ]
            ));
    }

    public function getLogo(array $record): string
    {
        $slug = preg_replace('/[^a-z0-9]+/i', '', Arr::get($record, 'lender'));

        return sprintf('lender-logo-%s', Str::lower($slug));
    }

    public function parse(): void
    {
        $stream = fopen($this->path, 'r');

        while ($row = fgetcsv($stream)) {
            $this->records->push($row);
        }

        $this->records = $this->records->transpose();

        $this->headers = $this->getHeaders();

        $this
            ->records
            ->transform(fn ($record) => $record->map(fn ($value) => trim($value))->toArray())
            ->transform(fn ($record) => $this->headers->map(fn ($header) => $header['slug'])->combine($record)->toArray())
            ->transform(fn ($record) => [
                'lender' => $this->parseLender($record),
                'facets' => $this->parseFacets($record),
            ]);

        fclose($stream);
    }

    public function records(): Collection
    {
        return $this->records;
    }

    protected function parseAssetTypes($facet)
    {
        return collect(explode("\n", Arr::get($facet, '0')))
            ->map(fn ($value) => trim($value))
            ->unique(fn ($value) => strtolower($value))
            ->sort()
            ->implode("\n");
    }

    protected function parseFacets(array $record): Collection
    {
        return collect($record)
            ->except(['lender', 'prime', 'mid-prime', 'sub-prime'])
            ->groupBy(fn ($value, $key) => Str::before($key, '-summary'))
            ->reject(fn ($value, $key) => blank($key))
            ->map(function ($facet, $type) {
                if ($type == 'asset-types') {
                    data_set($facet, '0', $this->parseAssetTypes($facet));
                }

                return $facet;
            })
            ->map(fn ($facet, $type) => [
                'source' => $this->source(),
                'applicant_type' => $this->applicantType(),
                'loan_type' => $this->facetLoanType(),
                'classification' => $this->config->category,
                'industry' => $this->config->industry,
                'name' => data_get(
                    $this->headers->first(fn (array $header): bool => $header['slug'] === $type),
                    'name'
                ),
                'type' => $type,
                'label' => trim($facet[0] ?? '') ?: null,
                'summary' => trim($facet[1] ?? '') ?: null,
            ])
            ->values();
    }

    protected function parseLender(array $record): array
    {
        return [
            'name' => Arr::get($record, 'lender'),
            'logo' => $this->getLogo($record),
            'categories' => [
                'prime' => strtolower(Arr::get($record, 'prime')) === 'true',
                'midprime' => strtolower(Arr::get($record, 'mid-prime')) === 'true',
                'subprime' => strtolower(Arr::get($record, 'sub-prime')) === 'true',
            ],
            'active_from' => Date::now(),
        ];
    }
}
