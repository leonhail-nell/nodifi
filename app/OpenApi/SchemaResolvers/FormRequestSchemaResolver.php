<?php

declare(strict_types=1);

namespace App\OpenApi\SchemaResolvers;

use App\OpenApi\Builders\PropertyBuilder;
use App\OpenApi\Enums\PropertyType;
use App\OpenApi\Values\Property;
use App\Rules\AcceptedEnum;
use Illuminate\Contracts\Translation\Translator;
use Illuminate\Contracts\Validation\InvokableRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;
use Illuminate\Validation\InvokableValidationRule;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Validator;
use ReflectionEnum;
use ReflectionObject;

/**
 * Resolves openapi properties from a FormRequest object (using the rules object).
 * Some of the rules require deep introspection, and therefore there is some
 * gnarly reflection in here. I'm sorry.
 */
class FormRequestSchemaResolver
{
    private PropertyType $propertyType = PropertyType::Body;

    /**
     * @param  class-string  $class
     */
    public function supports(string $class): bool
    {
        return is_a($class, FormRequest::class, allow_string: true) && method_exists($class, 'rules');
    }

    /**
     * @param  class-string  $class
     */
    public function resolve(string $class): array
    {
        $this->propertyType = $this->getPropertyTypeFromRequestClass($class);

        return $this
            ->getRulesFromRequestClass($class)
            ->map(fn ($rules, $name) => $this->resolvePropertyFromRules($name, $rules))
            ->filter(fn ($property) => $property)
            ->values()
            ->toArray();
    }

    /**
     * @param  class-string  $class
     */
    private function getRulesFromRequestClass(string $class): Collection
    {
        // Rely on Laravel's validator to parse the rules object.
        $request = app($class);
        $validator = new Validator(app(Translator::class), [], $request->rules());

        return collect($validator->getRules());
    }

    /**
     * @param  class-string  $class
     */
    public function getPropertyTypeFromRequestClass(string $class): PropertyType
    {
        return $class::$propertyType ?? PropertyType::Body;
    }

    private function resolvePropertyFromRules(string $name, array $rules, bool $required = null, bool $collection = false): ?Property
    {
        $required = is_null($required) ? $this->rulesContains($rules, ['required']) : $required || $this->rulesContains($rules, ['required']);

        if (Str::contains($name, '.')) {
            // Dot notation is unsupported.
            return null;
        }

        return match (true) {
            $this->isArrayRule($rules) => $this->resolveArrayRule($name, $rules, $required),
            $this->isInRule($rules) => $this->resolveInRule($name, $rules, $required, $collection),
            $this->isEnumRule($rules) => $this->resolveEnumRule($name, $rules, $required, $collection),
            $this->isAcceptedEnumRule($rules) => $this->resolveAcceptedEnumRule($name, $rules, $required, $collection),
            $this->isDateRule($rules) => $this->resolveDateRule($name, $rules, $required, $collection),
            $this->isIntegerRule($rules) => $this->resolveIntegerRule($name, $rules, $required, $collection),
            $this->isNumericRule($rules) => $this->resolveNumericRule($name, $rules, $required, $collection),
            $this->isBooleanRule($rules) => $this->resolveBooleanRule($name, $rules, $required, $collection),
            $this->isStringRule($rules) => $this->resolveStringRule($name, $rules, $required, $collection),
            default => null
        };
    }

    private function isArrayRule(array $rules): bool
    {
        return $this->rulesContains($rules, ['array']);
    }

    private function isInRule(array $rules): bool
    {
        return $this->rulesContains($rules, ['in']);
    }

    private function isDateRule(array $rules): bool
    {
        return $this->rulesContains($rules, ['date']);
    }

    private function isIntegerRule(array $rules): bool
    {
        return $this->rulesContains($rules, ['integer']);
    }

    private function isNumericRule(array $rules): bool
    {
        return $this->rulesContains($rules, ['numeric', 'decimal']);
    }

    private function isBooleanRule(array $rules): bool
    {
        return $this->rulesContains($rules, ['boolean']);
    }

    private function isStringRule(array $rules): bool
    {
        return $this->rulesContains($rules, ['string']);
    }

    private function isEnumRule(array $rules): bool
    {
        return $this->rulesContains($rules, [Enum::class]);
    }

    private function isAcceptedEnumRule(array $rules): bool
    {
        return $this->rulesContains($rules, [AcceptedEnum::class]);
    }

    private function resolveArrayRule(string $name, array $rules, bool $required): ?Property
    {
        $arrayRule = collect($rules)->first(fn ($r) => Str::contains($r, 'array'));
        $arrayRules = Str::of($arrayRule)->after(':')->replace('array', '')->explode(',')->toArray();

        return $this->resolvePropertyFromRules($name, $arrayRules, $required, true);
    }

    private function resolveInRule(string $name, array $rules, bool $required, bool $collection): Property
    {
        $inRule = collect($rules)->first(fn ($r) => Str::contains($r, 'in:'));

        return (new PropertyBuilder($name, $this->propertyType))
            ->enum(Str::of($inRule)->after(':')->replace('"', '')->explode(',')->toArray())
            ->collection($collection)
            ->required($required)
            ->property();
    }

    private function resolveDateRule(string $name, array $rules, bool $required, bool $collection): Property
    {
        $dateRule = collect($rules)->first(fn ($r) => Str::contains($r, 'date:'));
        $dateFormat = Str::after($dateRule, ':');

        return (new PropertyBuilder($name, $this->propertyType))
            ->collection($collection)
            ->required($required)
            ->example(Date::parse('1970-01-01')->format($dateFormat ?: 'c'))
            ->property();
    }

    private function resolveIntegerRule(string $name, array $rules, bool $required, bool $collection): Property
    {
        return (new PropertyBuilder($name, $this->propertyType))
            ->int()
            ->collection($collection)
            ->required($required)
            ->min($this->parseMin($rules))
            ->max($this->parseMax($rules))
            ->property();
    }

    private function resolveNumericRule(string $name, array $rules, bool $required, bool $collection): Property
    {
        return (new PropertyBuilder($name, $this->propertyType))
            ->number()
            ->collection($collection)
            ->required($required)
            ->min($this->parseMin($rules))
            ->max($this->parseMax($rules))
            ->property();
    }

    private function resolveBooleanRule(string $name, array $rules, bool $required, bool $collection): Property
    {
        return (new PropertyBuilder($name, $this->propertyType))
            ->bool()
            ->collection($collection)
            ->required($required)
            ->property();
    }

    private function resolveStringRule(string $name, array $rules, bool $required, bool $collection): Property
    {
        return (new PropertyBuilder($name, $this->propertyType))
            ->collection($collection)
            ->required($required)
            ->min($this->parseMin($rules))
            ->max($this->parseMax($rules))
            ->property();
    }

    private function resolveEnumRule(string $name, array $rules, bool $required, bool $collection): ?Property
    {
        $rule = collect($rules)->first(fn ($r) => $r instanceof Enum);
        $reflectionObject = new ReflectionObject($rule);
        $property = $reflectionObject->getProperty('type');
        $class = $property->getValue($rule);

        if (! (new ReflectionEnum($class))->isBacked()) {
            return null;
        }

        return (new PropertyBuilder($name, $this->propertyType))
            ->collection($collection)
            ->required($required)
            ->enum($class)
            ->property();
    }

    private function resolveAcceptedEnumRule(string $name, array $rules, bool $required, bool $collection): Property
    {
        $rule = collect($rules)->first(fn ($r) => $this->normaliseRule($r) === AcceptedEnum::class);
        $acceptedEnumObject = $this->getInvokableRule($rule);
        $reflectionObject = new ReflectionObject($acceptedEnumObject);
        $reflectionProperty = $reflectionObject->getProperty('enum');
        $enum = $reflectionProperty->getValue($acceptedEnumObject);

        return (new PropertyBuilder($name, $this->propertyType))
            ->collection($collection)
            ->required($required)
            ->enum($enum::toValues())
            ->property();
    }

    private function parseMin(array $rules): ?string
    {
        if ($between = $this->parseBetween($rules)) {
            return $between->first();
        }

        if ($size = $this->parseSize($rules)) {
            return $size;
        }

        $minRule = collect($rules)->first(fn ($r) => is_string($r) && Str::contains($r, 'min'));

        return filled($minRule) ? Str::after($minRule, ':') : null;
    }

    private function parseMax(array $rules): ?string
    {
        if ($between = $this->parseBetween($rules)) {
            return $between->last();
        }

        if ($size = $this->parseSize($rules)) {
            return $size;
        }

        $minRule = collect($rules)->first(fn ($r) => is_string($r) && Str::contains($r, 'max'));

        return filled($minRule) ? Str::after($minRule, ':') : null;
    }

    private function parseBetween(array $rules): ?Collection
    {
        $betweenRule = collect($rules)->first(fn ($r) => is_string($r) && Str::contains($r, 'between'));
        if (is_null($betweenRule)) {
            return null;
        }

        return Str::of($betweenRule)
            ->after(':')
            ->explode(',');
    }

    public function parseSize(array $rules): ?string
    {
        $sizeRule = collect($rules)->first(fn ($r) => is_string($r) && Str::contains($r, 'size'));
        if (is_null($sizeRule)) {
            return null;
        }

        return Str::after($sizeRule, ':');
    }

    private function rulesContains(array $rules, array $contains): bool
    {
        return collect($contains)
            ->intersect(collect($rules)->map(fn ($r) => $this->normaliseRule($r)))
            ->isNotEmpty();
    }

    private function normaliseRule(mixed $rule)
    {
        if ($rule instanceof InvokableValidationRule) {
            return $this->getInvokableRule($rule)::class;
        }

        if (is_object($rule)) {
            return $rule::class;
        }

        return strtolower(Str::before($rule, ':'));
    }

    private function getInvokableRule(InvokableValidationRule $rule): ValidationRule|InvokableRule
    {
        $reflectionProperty = (new ReflectionObject($rule))->getProperty('invokable');

        return $reflectionProperty->getValue($rule);
    }
}
