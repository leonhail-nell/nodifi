<?php

declare(strict_types=1);

use App\ExternalApi\Enums\ExternalApiScopes;
use App\ExternalApi\Http\Controllers;

Route::get('/applications/{application:guid}', Controllers\ShowApplicationController::class)->middleware([
    'client:'.ExternalApiScopes::ApplicationsRead->value,
])->name('applications.show');

Route::prefix('/individuals')->name('individuals.')->group(function () {
    Route::get('/{individual}', Controllers\ShowIndividualController::class)->middleware([
        'client:'.ExternalApiScopes::IndividualsRead->value,
    ])->name('show');
});

Route::prefix('/partners')->name('partners.')->group(function () {
    Route::post('/', Controllers\CreatePartnerController::class)->middleware([
        'client:'.ExternalApiScopes::PartnersCreate->value,
    ])->name('store');

    Route::post('/{partner}/users', Controllers\CreatePartnerUserController::class)->middleware([
        'client:'.ExternalApiScopes::PartnersCreate->value,
    ])->name('users.store');
});

Route::prefix('/individuals')->name('individuals.')->group(function () {
    Route::post('/', Controllers\CreateIndividualController::class)->middleware([
        'client:'.ExternalApiScopes::IndividualsCreate->value,
    ])->name('store');
});

Route::prefix('/organisations')->name('organisations.')->group(function () {
    Route::post('/', Controllers\CreateOrganisationController::class)->middleware([
        'client:'.ExternalApiScopes::OrganisationsCreate->value,
    ])->name('store');

    Route::get('/{organisation}', Controllers\ShowOrganisationController::class)->middleware([
        'client:'.ExternalApiScopes::OrganisationsRead->value,
    ])->name('show');
});
