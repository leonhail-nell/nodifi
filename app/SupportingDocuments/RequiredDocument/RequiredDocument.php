<?php

namespace App\SupportingDocuments\RequiredDocument;

use App\Models\Application\Application;
use App\Models\Application\Asset;
use App\Models\Application\Person;
use App\Nodifi\Concerns\Makeable;
use App\SupportingDocuments\Requirement;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

abstract class RequiredDocument implements Arrayable
{
    use Makeable;

    public function __construct(
        public readonly Application|Asset|Person $owner,
        public readonly ?Collection $documents = new Collection,
        public readonly ?Person $primaryPerson = new Person,
    ) {
    }

    abstract public function category(): string;

    abstract public function isRequired(): bool;

    abstract public function key(): string;

    public static function fromRequirement(Requirement $requirement): self
    {
        return new static(
            $requirement->owner,
            $requirement->documents,
            $requirement->primaryPerson,
        );
    }

    public function description(): string
    {
        return __("supportingDocuments.description.{$this->key()}");
    }

    public function existingFiles(): array
    {
        return $this
            ->documents
            ->map(fn (string $path) => basename($path))
            ->filter(fn (string $path) => Str::startsWith($path, $this->uploadPrefix()))
            ->values()
            ->toArray();
    }

    public function label(): string
    {
        return __("supportingDocuments.label.{$this->key()}");
    }

    public function type(): string
    {
        return Str::of(class_basename(static::class))
            ->snake()
            ->title()
            ->replace('_', ' ')
            ->toString();
    }

    public function owner(): string
    {
        return Str::of($this->owner::class)->classBasename()->lower()->toString();
    }

    public function prefix(): string
    {
        return __("supportingDocuments.prefix.{$this->key()}");
    }

    public function uploadPrefix(): string
    {
        return "{$this->owner()}_{$this->owner->id}_{$this->category()}_{$this->prefix()}";
    }

    public function toArray(): array
    {
        return [$this->label() => [
            'upload_prefix' => $this->uploadPrefix(),
            'description' => $this->description(),
            'paths' => $this->existingFiles(),
        ]];
    }
}
