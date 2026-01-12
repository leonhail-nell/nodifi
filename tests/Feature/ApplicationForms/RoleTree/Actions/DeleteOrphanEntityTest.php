<?php

declare(strict_types=1);

use App\ApplicationForms\RoleTree\Actions\DeleteOrphanEntity;
use App\Models\Application\Asset;
use App\Models\Application\Business;
use App\Models\Application\Expense;
use App\Models\Application\Income;
use App\Models\Application\Liability;
use App\Models\Application\Person;
use Illuminate\Validation\ValidationException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe('person', function () {
    it('hard deletes an orphan person', function () {
        $person = Person::factory()->create();

        expect($person->isOrphan())->toBeTrue();

        app(DeleteOrphanEntity::class)($person);

        expect(Person::find($person->id))->toBeNull();
    });

    it('deletes orphaned financial objects when deleting orphan person', function () {
        $person = Person::factory()->create();
        $income = Income::factory()->create();
        $asset = Asset::factory()->create();
        $liability = Liability::factory()->create();
        $expense = Expense::factory()->create();

        $person->incomes()->attach($income);
        $person->assets()->attach($asset);
        $person->liabilities()->attach($liability);
        $person->expenses()->attach($expense);

        app(DeleteOrphanEntity::class)($person);

        // Financial objects should be deleted since they have no other owners
        expect(Income::find($income->id))->toBeNull();
        expect(Asset::find($asset->id))->toBeNull();
        expect(Liability::find($liability->id))->toBeNull();
        expect(Expense::find($expense->id))->toBeNull();
    });

    it('preserves financial objects shared with another person when deleting orphan person', function () {
        $person = Person::factory()->create();
        $otherPerson = Person::factory()->create();
        $income = Income::factory()->create();
        $asset = Asset::factory()->create();
        $liability = Liability::factory()->create();
        $expense = Expense::factory()->create();

        $person->incomes()->attach($income);
        $person->assets()->attach($asset);
        $person->liabilities()->attach($liability);
        $person->expenses()->attach($expense);

        // Also attach to another person
        $otherPerson->incomes()->attach($income);
        $otherPerson->assets()->attach($asset);
        $otherPerson->liabilities()->attach($liability);
        $otherPerson->expenses()->attach($expense);

        app(DeleteOrphanEntity::class)($person);

        // Financial objects should still exist since they're shared with another person
        expect(Income::find($income->id))->not->toBeNull();
        expect(Asset::find($asset->id))->not->toBeNull();
        expect(Liability::find($liability->id))->not->toBeNull();
        expect(Expense::find($expense->id))->not->toBeNull();

        // And should still be attached to the other person
        expect($income->fresh()->people)->toHaveCount(1);
        expect($asset->fresh()->people)->toHaveCount(1);
        expect($liability->fresh()->people)->toHaveCount(1);
        expect($expense->fresh()->people)->toHaveCount(1);
    });

    it('preserves financial objects shared with a business when deleting orphan person', function () {
        $person = Person::factory()->create();
        $business = Business::factory()->create();
        $income = Income::factory()->create();
        $asset = Asset::factory()->create();
        $liability = Liability::factory()->create();
        $expense = Expense::factory()->create();

        $person->incomes()->attach($income);
        $person->assets()->attach($asset);
        $person->liabilities()->attach($liability);
        $person->expenses()->attach($expense);

        // Also attach to a business
        $business->incomes()->attach($income);
        $business->assets()->attach($asset);
        $business->liabilities()->attach($liability);
        $business->expenses()->attach($expense);

        app(DeleteOrphanEntity::class)($person);

        // Financial objects should still exist since they're shared with a business
        expect(Income::find($income->id))->not->toBeNull();
        expect(Asset::find($asset->id))->not->toBeNull();
        expect(Liability::find($liability->id))->not->toBeNull();
        expect(Expense::find($expense->id))->not->toBeNull();

        // And should still be attached to the business
        expect($income->fresh()->businesses)->toHaveCount(1);
        expect($asset->fresh()->businesses)->toHaveCount(1);
        expect($liability->fresh()->businesses)->toHaveCount(1);
        expect($expense->fresh()->businesses)->toHaveCount(1);
    });

    it('throws validation exception when person is not an orphan', function () {
        $person = Person::factory()->director()->create();

        expect($person->isOrphan())->toBeFalse();

        app(DeleteOrphanEntity::class)($person);
    })->throws(ValidationException::class);
});

describe('business', function () {
    it('hard deletes an orphan business', function () {
        $business = Business::factory()->create();

        expect($business->isOrphan())->toBeTrue();

        app(DeleteOrphanEntity::class)($business);

        expect(Business::find($business->id))->toBeNull();
    });

    it('deletes orphaned financial objects when deleting orphan business', function () {
        $business = Business::factory()->create();
        $income = Income::factory()->create();
        $asset = Asset::factory()->create();
        $liability = Liability::factory()->create();
        $expense = Expense::factory()->create();

        $business->incomes()->attach($income);
        $business->assets()->attach($asset);
        $business->liabilities()->attach($liability);
        $business->expenses()->attach($expense);

        app(DeleteOrphanEntity::class)($business);

        // Financial objects should be deleted since they have no other owners
        expect(Income::find($income->id))->toBeNull();
        expect(Asset::find($asset->id))->toBeNull();
        expect(Liability::find($liability->id))->toBeNull();
        expect(Expense::find($expense->id))->toBeNull();
    });

    it('preserves financial objects shared with another business when deleting orphan business', function () {
        $business = Business::factory()->create();
        $otherBusiness = Business::factory()->create();
        $income = Income::factory()->create();
        $asset = Asset::factory()->create();
        $liability = Liability::factory()->create();
        $expense = Expense::factory()->create();

        $business->incomes()->attach($income);
        $business->assets()->attach($asset);
        $business->liabilities()->attach($liability);
        $business->expenses()->attach($expense);

        // Also attach to another business
        $otherBusiness->incomes()->attach($income);
        $otherBusiness->assets()->attach($asset);
        $otherBusiness->liabilities()->attach($liability);
        $otherBusiness->expenses()->attach($expense);

        app(DeleteOrphanEntity::class)($business);

        // Financial objects should still exist since they're shared with another business
        expect(Income::find($income->id))->not->toBeNull();
        expect(Asset::find($asset->id))->not->toBeNull();
        expect(Liability::find($liability->id))->not->toBeNull();
        expect(Expense::find($expense->id))->not->toBeNull();

        // And should still be attached to the other business
        expect($income->fresh()->businesses)->toHaveCount(1);
        expect($asset->fresh()->businesses)->toHaveCount(1);
        expect($liability->fresh()->businesses)->toHaveCount(1);
        expect($expense->fresh()->businesses)->toHaveCount(1);
    });

    it('preserves financial objects shared with a person when deleting orphan business', function () {
        $business = Business::factory()->create();
        $person = Person::factory()->create();
        $income = Income::factory()->create();
        $asset = Asset::factory()->create();
        $liability = Liability::factory()->create();
        $expense = Expense::factory()->create();

        $business->incomes()->attach($income);
        $business->assets()->attach($asset);
        $business->liabilities()->attach($liability);
        $business->expenses()->attach($expense);

        // Also attach to a person
        $person->incomes()->attach($income);
        $person->assets()->attach($asset);
        $person->liabilities()->attach($liability);
        $person->expenses()->attach($expense);

        app(DeleteOrphanEntity::class)($business);

        // Financial objects should still exist since they're shared with a person
        expect(Income::find($income->id))->not->toBeNull();
        expect(Asset::find($asset->id))->not->toBeNull();
        expect(Liability::find($liability->id))->not->toBeNull();
        expect(Expense::find($expense->id))->not->toBeNull();

        // And should still be attached to the person
        expect($income->fresh()->people)->toHaveCount(1);
        expect($asset->fresh()->people)->toHaveCount(1);
        expect($liability->fresh()->people)->toHaveCount(1);
        expect($expense->fresh()->people)->toHaveCount(1);
    });

    it('throws validation exception when business is not an orphan', function () {
        $business = Business::factory()->primaryCompanyBusiness()->create();

        expect($business->isOrphan())->toBeFalse();

        app(DeleteOrphanEntity::class)($business);
    })->throws(ValidationException::class);
});
