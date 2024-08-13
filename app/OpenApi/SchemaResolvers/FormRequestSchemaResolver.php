<?php

declare(strict_types=1);

namespace App\OpenApi\SchemaResolvers;

use App\OpenApi\Builders\PropertyBuilder;
use App\OpenApi\Enums\PropertyType;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Property;
use App\OpenApi\Values\Schema;
use App\Rules\AcceptedEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\NestedRules;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Validation\Rules\In;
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

        $properties = $this
            ->getRulesFromRequestClass($class)
            ->map(fn ($rules, $name) => $this->resolvePropertyFromRules($name, $rules));

        return $this->mergeNestedProperties($properties)
            ->filter(fn ($property) => $property)
            ->values()
            ->toArray();
    }

    /**
     * @param  class-string  $class
     */
    public function getPropertyTypeFromRequestClass(string $class): PropertyType
    {
        return $class::$propertyType ?? PropertyType::Body;
    }

    public function mergeNestedProperties(Collection $properties, int $level = 0): Collection
    {
        // Here we handle parsing rules in nested rules. We do this by finding
        // rules that are nested then iterating over their children and
        // converting them to schema properties.

        // We only want to modify the nested properties.
        $nestedProperties = $properties
            ->filter(fn ($value, $key) => Str::contains($key, '.'))
            ->mapToGroups(fn ($value, $key) => match (true) {
                // Array of an object.
                Str::isMatch('/^[a-zA-Z]+\.\*.+/', $key) => [
                    Str::before($key, '*').'*' => [trim(Str::after($key, '.*'), '.') => $value],
                ],
                // Array of a primitive.
                Str::isMatch('/^[a-zA-Z]+\.\*/', $key) => [
                    Str::before($key, '*').'*' => ['*' => $value],
                ],
                // Nested object.
                default => [
                    Str::before($key, '.') => [Str::after($key, '.') => $value],
                ]
            })
            ->map->collapse()
            ->map(fn ($value) => $this->mergeNestedProperties($value))
            ->map->filter()
            ->map(fn ($value, $key) => match (true) {
                // Converts the nested collections into a schema property.
                $value->keys()->first() === '*' => (new PropertyBuilder(trim($key, '.*'), $this->propertyType))
                    ->fromProperty($value->first())
                    ->collection(Str::contains($key, '*'))
                    ->property(),
                default => (new PropertyBuilder(trim($key, '.*'), $this->propertyType))
                    ->collection(Str::contains($key, '*'))
                    ->schema(OpenApi::schema('', function ($builder) use ($value) {
                        $value->each(fn ($property, $name) => match (true) {
                            $property instanceof Schema => $builder->property(
                                (new PropertyBuilder($name, $this->propertyType))
                                    ->schema($property)
                                    ->property()
                            ),
                            $property instanceof Property => $builder->property($property),
                            default => null
                        });
                    }))->property()
            });

        // Add the nested properties back into the list.
        return $properties
            ->filter(fn ($value, $key) => ! Str::contains($key, '.'))
            ->merge($nestedProperties);
    }

    public function resolveNestedRule(string $name, NestedRules|array $rules): ?Property
    {
        if ($rules instanceof NestedRules) {
            return null;
        }

        $nestedName = Str::after($name, '.');
        $isCollection = Str::startsWith($nestedName, '*');

        if ($isCollection) {
            $nestedName = Str::after($nestedName, '.');
        }

        return $this->resolvePropertyFromRules($nestedName, $rules);
    }

    public function parseSize(array $rules): ?string
    {
        $sizeRule = collect($rules)->first(fn ($r) => is_string($r) && Str::contains($r, 'size'));

        if (is_null($sizeRule)) {
            return null;
        }

        return Str::after($sizeRule, ':');
    }

    /**
     * @param  class-string  $class
     */
    private function getRulesFromRequestClass(string $class): Collection
    {
        $request = new $class();

        return collect($request->rules())
            ->map(fn ($value) => (is_string($value)) ? explode('|', $value) : $value);
    }

    private function resolvePropertyFromRules(
        string $name,
        NestedRules|array $rules,
        ?bool $required = null,
        bool $collection = false,
    ): ?Property {
        $required = is_null($required)
            ? $this->rulesContains($rules, ['required'])
            : $required || $this->rulesContains($rules, ['required']);

        return match (true) {
            $this->isNestedRule($name) => $this->resolveNestedRule($name, $rules),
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

    private function isNestedRule(string $name): bool
    {
        return Str::contains($name, '.');
    }

    private function isArrayRule(array $rules): bool
    {
        return $this->rulesContains($rules, ['array']);
    }

    private function isInRule(array $rules): bool
    {
        return $this->rulesContains($rules, ['in', In::class]);
    }

    private function isDateRule(array $rules): bool
    {
        return $this->rulesContains($rules, ['date', 'date_format']);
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
        $inRule = collect($rules)
            ->filter(fn ($r) => is_string($r) || $r instanceof In)
            ->first(fn ($r) => Str::contains((string) $r, 'in:'));

        return (new PropertyBuilder($name, $this->propertyType))
            ->enum(Str::of($inRule)->after(':')->replace('"', '')->explode(',')->toArray())
            ->collection($collection)
            ->required($required)
            ->property();
    }

    private function resolveDateRule(string $name, array $rules, bool $required, bool $collection): Property
    {
        $dateRule = collect($rules)->first(fn ($r) => Str::is($r, 'date') || Str::contains($r, 'date_format:'));
        $dateFormat = ($dateRule === 'date' ? 'Y-m-d\TH:i:sP' : Str::after($dateRule, ':')) ?: 'Y-m-d';

        return (new PropertyBuilder($name, $this->propertyType))
            ->collection($collection)
            ->required($required)
            ->date($dateFormat)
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
        $acceptedEnumObject = collect($rules)->first(fn ($r) => $this->normaliseRule($r) === AcceptedEnum::class);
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

    private function rulesContains(NestedRules|array $rules, array $contains): bool
    {
        if ($rules instanceof NestedRules) {
            return false;
        }

        return collect($contains)
            ->intersect(collect($rules)->map(fn ($r) => $this->normaliseRule($r)))
            ->isNotEmpty();
    }

    private function normaliseRule(mixed $rule)
    {
        if (is_object($rule)) {
            return $rule::class;
        }

        return strtolower(Str::before($rule, ':'));
    }
}
