<?php

declare(strict_types=1);

use App\ExternalApi\Enums as Scopes;
use App\ExternalApi\Http\Controllers;

Route::prefix('/applications')->name('applications.')->group(function () {
    Route::get('/{application:guid}', Controllers\ShowApplicationController::class)->middleware([
        'client:'.Scopes\ApplicationScopes::Read->value,
    ])->name('show');
});
