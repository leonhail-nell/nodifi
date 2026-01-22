<?php

declare(strict_types=1);

namespace App\Scramble;

use App\Scramble\Attributes\EnumFormat as EnumFormatAttribute;
use Dedoc\Scramble\Extensions\TypeToSchemaExtension;
use Dedoc\Scramble\Support\Generator\ClassBasedReference;
use Dedoc\Scramble\Support\Generator\Reference;
use Dedoc\Scramble\Support\Generator\Types\IntegerType;
use Dedoc\Scramble\Support\Generator\Types\StringType;
use Dedoc\Scramble\Support\Generator\Types\Type as OpenApiType;
use Dedoc\Scramble\Support\Generator\Types\UnknownType;
use Dedoc\Scramble\Support\PhpDoc;
use Dedoc\Scramble\Support\Type\NullType;
use Dedoc\Scramble\Support\Type\ObjectType;
use Dedoc\Scramble\Support\Type\Type;
use Dedoc\Scramble\Support\Type\Union;
use Illuminate\Support\Str;
use ReflectionClass;
use Spatie\Enum\Enum;

class SpatieEnumToSchemaExtension extends TypeToSchemaExtension
{
    public function shouldHandle(Type $type): bool
    {
        if ($type instanceof ObjectType && is_subclass_of($type->name, Enum::class, true)) {
            return true;
        }

        if ($type instanceof Union) {
            $nonNullTypes = collect($type->types)->reject(fn (Type $t) => $t instanceof NullType);

            if ($nonNullTypes->count() === 1) {
                $nonNullType = $nonNullTypes->first();

                return $nonNullType instanceof ObjectType
                    && is_subclass_of($nonNullType->name, Enum::class, true);
            }
        }

        return false;
    }

    public function toSchema(Type $type): OpenApiType
    {
        $isNullable = false;

        if ($type instanceof Union) {
            $isNullable = true;
            $type = collect($type->types)->first(fn (Type $t) => ! ($t instanceof NullType));
        }

        /** @var ObjectType $type */
        $enumClass = $type->name;

        // Determine whether to use labels or values based on @enum-format annotation
        $format = $this->getEnumFormat($type);
        $values = match ($format) {
            'labels' => $enumClass::toLabels(),
            default => $enumClass::toValues(), // 'values' or null (default)
        };

        if (empty($values)) {
            return new UnknownType();
        }

        $firstValue = $values[0];
        $schemaType = is_string($firstValue) ? new StringType() : new IntegerType();
        $schemaType->enum($values);

        if ($isNullable) {
            $schemaType->nullable(true);
        }

        $this->addEnumDescription($type, $schemaType);

        return $schemaType;
    }

    public function reference(Type $type): ?Reference
    {
        if ($type instanceof Union) {
            return null;
        }

        // If @enum-format annotation is present, don't use a reference.
        // This allows different usages of the same enum to have different schemas (labels vs values).
        if ($this->getEnumFormat($type) !== null) {
            return null;
        }

        /** @var ObjectType $type */
        return ClassBasedReference::create(
            'schemas',
            $type->name,
            $this->components
        );
    }

    protected function addEnumDescription(ObjectType $type, OpenApiType $schemaType): void
    {
        /** @var class-string $enumClass */
        $enumClass = $type->name;

        $reflection = new ReflectionClass($enumClass);

        $doc = PhpDoc::parse($reflection->getDocComment() ?: '/** */');
        $description = trim(Str::replace("\n", ' ', $doc->getAttribute('summary').' '.$doc->getAttribute('description')));

        if ($description) {
            $schemaType->setDescription($description."\n".$schemaType->description);
            $schemaType->setAttribute('description', $description);
        }
    }

    /**
     * Extracts the enum format from the EnumFormat PHP attribute on the enum class.
     *
     * @return string|null Returns 'labels', 'values', or null if not specified
     */
    protected function getEnumFormat(Type $type): ?string
    {
        if (! ($type instanceof ObjectType)) {
            return null;
        }

        /** @var class-string $enumClass */
        $enumClass = $type->name;
        $reflection = new ReflectionClass($enumClass);

        $attributes = $reflection->getAttributes(EnumFormatAttribute::class);

        if (empty($attributes)) {
            return null;
        }

        $attribute = $attributes[0]->newInstance();

        return match ($attribute->format) {
            'labels', 'label' => 'labels',
            'values', 'value' => 'values',
            default => null,
        };
    }
}
