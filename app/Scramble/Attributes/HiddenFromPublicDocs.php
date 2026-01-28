<?php

declare(strict_types=1);

namespace App\Scramble\Attributes;

use Attribute;

/**
 * Marks a controller or method as hidden from public API documentation.
 *
 * Controllers/methods with this attribute will only appear in documentation
 * when accessed with a valid documentation access key via the experimental
 * docs route.
 *
 * Can be applied at class level (hides all methods) or method level (hides specific methods).
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD)]
final class HiddenFromPublicDocs {}
