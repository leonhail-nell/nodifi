<?php

declare(strict_types=1);

namespace Tests;

use Tests\Concerns\HasQuotes;

abstract class QuoteTestCase extends TestCase
{
    use HasQuotes;
}
