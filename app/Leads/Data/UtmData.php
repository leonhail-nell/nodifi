<?php

declare(strict_types=1);

namespace App\Leads\Data;

use App\Data\Data;
use App\Models\Application\Lead;
use Illuminate\Support\Str;

class UtmData extends Data
{
    public function __construct(
        public ?string $content = null,
        public ?string $medium = null,
        public ?string $source = null,
        public ?string $campaign = null,
        public ?string $term = null,
    ) {}

    public static function fromLead(Lead $lead): self
    {
        return new self(
            content: $lead->utm_content,
            medium: $lead->utm_medium,
            source: $lead->utm_source,
            campaign: $lead->utm_campaign,
            term: $lead->utm_term,
        );
    }

    public function asNotesString(): string
    {
        return collect(get_object_vars($this))
            ->filter()
            ->mapWithKeys(fn ($value, $key) => [Str::title($key) => $value])
            ->map(fn ($value, $key) => "UTM {$key}: {$value}")
            ->join("\n");
    }
}
