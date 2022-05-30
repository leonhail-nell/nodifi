<?php

namespace App\Nodifi\Lixi;

use Illuminate\Support\Str;
use Spatie\DataTransferObject\DataTransferObjectError;
use TypeError;

class LixiDataTransferObjectError extends TypeError
{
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

        return vsprintf('Element `lixi.%s%s` should be of type `%s`. Received `%s`, which is %s.', [
            $this->invalidTypePath(),
            $this->element,
            $this->expectedType(),
            $this->actual,
            $this->type,
        ]);
    }

    protected function parseInvalidType(): void
    {
        preg_match(
            '/`(.*)` to be of type `(.*)`, instead got value `(.*)`, which is ([^\.]+)/',
            $this->dataTransferObjectError->getMessage(),
            $matches
        );

        [$this->property, $this->expected, $this->actual, $this->type] = collect($matches)->slice(1)->values();
        [$this->path, $this->element] = explode('::', $this->property);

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
