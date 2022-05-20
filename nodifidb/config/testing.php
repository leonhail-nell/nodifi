<?php

return [
    // Whether or not Flex tables should be truncated prior to seeding.
    // This should be false for testing, otherwise transaction rollbacks will not run.
    'should_truncate_flex' => env('TESTING_SHOULD_TRUNCATE_FLEX', true),
];
