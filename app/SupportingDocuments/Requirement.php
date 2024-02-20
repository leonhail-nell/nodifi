<?php

declare(strict_types=1);

namespace App\SupportingDocuments;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Person;
use App\Nodifi\Concerns\Makeable;
use App\SupportingDocuments\RequiredDocument\RequiredDocument;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

abstract class Requirement implements Arrayable
{
    use Makeable;

    public function __construct(
        public readonly Application|Asset|Person $owner,
        public readonly ?Collection $documents = new Collection,
        public readonly ?Person $primaryPerson = new Person,
    ) {
    }

    abstract public function requirements(): Collection;

    public function category(): string
    {
        return Str::of($this->name())->singular()->snake()->toString();
    }

    public function requiresDocuments(): bool
    {
        return $this->requirements()->isNotEmpty();
    }

    public function name(): string
    {
        return Str::of(class_basename(static::class))->kebab()->replace('-', ' ')->ucwords()->toString();
    }

    public function owner(): string
    {
        return Str::of($this->owner::class)->classBasename()->lower()->toString();
    }

    public function prefix(): string
    {
        return "{$this->owner()}_{$this->owner->id}";
    }

    public function toArray()
    {
        return $this
            ->requirements()
            ->map(fn (RequiredDocument $document) => $document->toArray())
            ->collapse()
            ->toArray();
    }

    protected function description(string $key): string
    {
        return __("supportingDocuments.description.{$this->category()}.{$key}");
    }

    protected function label(string $key): string
    {
        return __("supportingDocuments.label.{$this->category()}.{$key}");
    }

    protected function requirementPrefix(string $key): string
    {
        return __("supportingDocuments.prefix.{$this->category()}.{$key}");
    }
}
