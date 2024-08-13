<?php

use Illuminate\Http\Response;

dataset('featureFlagProvider', function () {
    yield 'Enabled' => [true, Response::HTTP_OK];

    yield 'Disabled' => [false, Response::HTTP_NOT_FOUND];
});
