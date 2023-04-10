<?php

declare(strict_types=1);

namespace App\SupportingDocuments;

use App\Models\Application\Person;
use App\Nodifi\Concerns\Makeable;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

abstract class Requirement implements Arrayable
{
    use Makeable;

    public function __construct(
        protected Person $person,
        protected ?Collection $documents = null,
        protected ?Person $primaryPerson = null
    ) {
        $this->primaryPerson ??= Person::make();
        $this->documents ??= collect();
    }

    abstract public function requirements(): Collection;

    public function name(): string
    {
        return Str::of(class_basename(static::class))->kebab()->replace('-', ' ')->ucwords()->toString();
    }

    public function category(): string
    {
        return Str::of($this->name())->singular()->snake()->toString();
    }

    public function prefix(): string
    {
        return "person_{$this->person->id}";
    }

    public function documentPrefix(): string
    {
        return "{$this->prefix()}_{$this->category()}";
    }

    public function toArray()
    {
        return [
            'name' => $this->name(),
            'requirements' => $this->requirements()->toArray(),
            'document_prefix' => $this->documentPrefix(),
            'paths' => $this->existingFiles(),
        ];
    }

    protected function label(string $key): string
    {
        return __("supportingDocuments.label.{$this->category()}.{$key}");
    }

    protected function description(string $key): string
    {
        return __("supportingDocuments.description.{$this->category()}.{$key}");
    }

    /**
     * @return array<string, string>
     */
    protected function require(string $key): array
    {
        return [$this->label($key) => $this->description($key)];
    }

    protected function existingFiles(): array
    {
        return $this
            ->documents
            ->map(fn (string $path) => basename($path))
            ->filter(fn (string $path) => Str::startsWith($path, $this->documentPrefix()))
            ->values()
            ->toArray();
    }
}
