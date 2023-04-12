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

    public function existingFiles(): array
    {
        return $this
            ->documents
            ->map(fn (string $path) => basename($path))
            ->filter(fn (string $path) => Str::startsWith($path, $this->documentPrefix()))
            ->values()
            ->toArray();
    }

    public function toArray()
    {
        return [
            'name' => $this->name(),
            'requirements' => $this->requirements(),
            'paths' => $this->existingFiles(),
        ];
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

    /**
     * @return array<string, array{'document_prefix': string, 'description': string}>
     */
    protected function require(string $key): array
    {
        return [$this->label($key) => [
            'document_prefix' => "{$this->documentPrefix()}_{$this->requirementPrefix($key)}",
            'description' => $this->description($key),
        ]];
    }
}
