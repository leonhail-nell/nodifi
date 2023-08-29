<?php

namespace Tests\Concerns;

use Spatie\Snapshots\MatchesSnapshots as BaseMatchesSnapshots;

trait MatchesSnapshots
{
    use BaseMatchesSnapshots;
    use PreparesXml;
}
