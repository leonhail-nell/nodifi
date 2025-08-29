<?php

declare(strict_types=1);

namespace App\Nodifi\Support\Specifications\Data;

use App\Nodifi\Support\Specifications\Contracts\Specification;
use App\Nodifi\Support\Specifications\Enums\SpecificationMessageSeverity;
use Illuminate\Database\Eloquent\Model;

class SpecificationMessage
{
    /**
     * @param  class-string<\App\Nodifi\Support\Specifications\Contracts\Specification>  $specification
     */
    public function __construct(
        public string $specification,
        public string $name,
        public string $message,
        public SpecificationMessageSeverity $severity = SpecificationMessageSeverity::Warning,
        public ?SpecificationMessageEntity $entity = null,
        public bool $isMissing = false,
    ) {}

    public static function fromSpecification(Specification $specification): self
    {
        return new self(
            specification: $specification::class,
            name: '',
            message: '',
        );
    }

    public function name(string $name = '', string $message = ''): self
    {
        return new self(
            specification: $this->specification,
            name: $name,
            message: $message,
            severity: $this->severity,
            entity: $this->entity,
            isMissing: $this->isMissing,
        );
    }

    public function missing(): self
    {
        return new self(
            specification: $this->specification,
            name: $this->name,
            message: $this->message,
            severity: $this->severity,
            entity: $this->entity,
            isMissing: true,
        );
    }

    public function missingIf(bool $condition): self
    {
        return $condition ? $this->missing() : $this;
    }

    public function missingUnless(bool $condition): self
    {
        return $this->missingIf(! $condition);
    }

    public function info(): self
    {
        return new self(
            specification: $this->specification,
            name: $this->name,
            message: $this->message,
            severity: SpecificationMessageSeverity::Info,
            entity: $this->entity,
            isMissing: $this->isMissing,
        );
    }

    public function infoIf(bool $condition = true): self
    {
        return $condition ? $this->info() : $this;
    }

    public function infoUnless(bool $condition = true): self
    {
        return $this->infoIf(! $condition);
    }

    public function warning(): self
    {
        return new self(
            specification: $this->specification,
            name: $this->name,
            message: $this->message,
            severity: SpecificationMessageSeverity::Warning,
            entity: $this->entity,
            isMissing: $this->isMissing,
        );
    }

    public function warningIf(bool $condition = true): self
    {
        return $condition ? $this->warning() : $this;
    }

    public function warningUnless(bool $condition = true): self
    {
        return $this->warningIf(! $condition);
    }

    public function model(?Model $model): self
    {
        return new self(
            specification: $this->specification,
            name: $this->name,
            message: $this->message,
            severity: $this->severity,
            entity: $model ? SpecificationMessageEntity::fromModel($model) : null,
            isMissing: $this->isMissing,
        );
    }

    public function entity(string $type, string $id): self
    {
        return new self(
            specification: $this->specification,
            name: $this->name,
            message: $this->message,
            severity: $this->severity,
            entity: new SpecificationMessageEntity(
                type: $type,
                id: $id,
            ),
            isMissing: $this->isMissing,
        );
    }

    public function isFailure(): bool
    {
        return $this->severity->isFailure();
    }

    public function isNotFailure(): bool
    {
        return ! $this->isFailure();
    }
}
