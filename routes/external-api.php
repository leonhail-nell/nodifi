<?php

declare(strict_types=1);

use App\ExternalApi\Enums as Scopes;
use App\ExternalApi\Http\Controllers;

Route::get('/applications/{application:guid}', Controllers\ShowApplicationController::class)->middleware([
    'client:'.Scopes\ApplicationScopes::Read->value,
])->name('applications.show');

Route::prefix('/partners')->name('partners.')->group(function () {
    Route::post('/', Controllers\CreatePartnerController::class)->middleware([
        'client:'.Scopes\PartnerScopes::Create->value,
    ])->name('store');

    Route::post('/{partner}/users', Controllers\CreatePartnerUserController::class)->middleware([
        'client:'.Scopes\PartnerScopes::Create->value,
    ])->name('users.store');
});
