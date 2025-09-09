<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi;

use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObjectError;
use TypeError;

class LixiDataTransferObjectError extends TypeError
{
    public ?string $actual = null;

    public ?string $element = null;

    public ?string $expected = null;

    public ?string $path = null;

    public ?string $property = null;

    public ?string $type = null;

    protected DataTransferObjectError $dataTransferObjectError;

    public function __construct(DataTransferObjectError $error)
    {
        $this->dataTransferObjectError = $error;

        parent::__construct($this->parseMessage());
    }

    public function isInvalidType(): bool
    {
        return Str::startsWith($this->dataTransferObjectError->getMessage(), 'Invalid type:');
    }

    protected function parseMessage(): string
    {
        if (! $this->isInvalidType()) {
            return 'Please check your payload and try again';
        }

        $this->parseInvalidType();

        return vsprintf('Element `lixi.%s%s` should be of type `%s`. Received `%s`%s.', [
            $this->invalidTypePath(),
            $this->element,
            $this->expectedType(),
            $this->actual,
            $this->type ? sprintf(', which is %s', $this->type) : null,
        ]);
    }

    protected function parseInvalidType(): void
    {
        preg_match(
            '/`(.*)` to be of type `(.*)`, instead got value `(.*)`(, which is ([^\.]+))?/',
            $this->dataTransferObjectError->getMessage(),
            $matches
        );

        $matches = collect($matches)->slice(1);

        if ($matches->count() === 3) {
            [$this->property, $this->expected, $this->actual] = $matches->values();
        } else {
            [$this->property, $this->expected, $this->actual, $this->type] = $matches->values();
        }

        [$this->path, $this->element] = explode('::', $this->property ?: '');

        $this->element = with(Str::studly($this->element), function (string $element): string {
            return $this->isPrimitive() ? "@{$element}" : ".{$element}";
        });
    }

    private function isPrimitive(): bool
    {
        return in_array($this->type, ['string', 'integer', 'float', 'boolean']);
    }

    private function invalidTypePath()
    {
        return str_replace('\\', '.', Str::after($this->path, 'App\\Nodifi\\Lixi\\Resources\\'));
    }

    private function expectedType()
    {
        return str_replace('\\', '.', Str::after($this->expected, 'App\\Nodifi\\Lixi\\Resources\\'));
    }
}
