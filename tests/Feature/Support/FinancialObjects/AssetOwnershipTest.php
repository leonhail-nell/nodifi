<?php

declare(strict_types=1);

use App\Models\Application\Asset;
use App\Models\Application\Expense;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\FinancialObjects\AssetOwnership;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe('AssetOwnership::isOwnedOutright()', function () {
    it('returns true when the asset has an expense of kind "Own Outright"', function () {
        $asset = Asset::factory()->create();
        $asset->expenses()->save(Expense::factory()->create([
            'kind_id' => Kinds\Expense::ownOutright(),
        ]));

        expect(AssetOwnership::make($asset)->isOwnedOutright())->toBeTrue();
    });

    it('returns false when the asset does not have an expense of kind "Own Outright"', function () {
        $asset = Asset::factory()->create();
        $asset->expenses()->save(Expense::factory()->create([
            'kind_id' => Kinds\Expense::carLoan(),
        ]));

        expect(AssetOwnership::make($asset)->isOwnedOutright())->toBeFalse();
    });

    it('returns false when the asset does not have any expenses', function () {
        $asset = Asset::factory()->create();

        expect(AssetOwnership::make($asset)->isOwnedOutright())->toBeFalse();
    });
});

describe('AssetOwnership::setOwnedOutright()', function () {
    it('sets the empty expense object on an empty asset', function () {
        $asset = Asset::factory()->create();

        expect(AssetOwnership::make($asset)->setOwnedOutright()->isOwnedOutright())->toBeTrue();

        expect($asset)->expenses->toHaveCount(1);
    });

    it('sets the empty expense object on an asset that is already owned outright', function () {
        $asset = Asset::factory()->create();
        $asset->expenses()->save(Expense::factory()->create([
            'kind_id' => Kinds\Expense::ownOutright(),
        ]));

        expect(AssetOwnership::make($asset)->setOwnedOutright()->isOwnedOutright())->toBeTrue();

        expect($asset)->expenses->toHaveCount(1);
    });

    it('sets the empty expense object on an asset that is not already owned outright', function () {
        $asset = Asset::factory()->create();
        $asset->expenses()->save(Expense::factory()->create([
            'kind_id' => Kinds\Expense::mortgageInvestment(),
        ]));

        expect(AssetOwnership::make($asset)->setOwnedOutright()->isOwnedOutright())->toBeTrue();

        expect($asset)->expenses->toHaveCount(1);
    });

    it('removes the empty expense object on assets that are not owned outright', function () {
        $asset = Asset::factory()->create();
        $asset->expenses()->save(Expense::factory()->create([
            'kind_id' => Kinds\Expense::ownOutright(),
        ]));

        expect(AssetOwnership::make($asset)->setOwnedOutright(false)->isOwnedOutright())->toBeFalse();

        expect($asset)->expenses->toBeEmpty();
    });
});
