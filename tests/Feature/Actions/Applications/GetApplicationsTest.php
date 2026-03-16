<?php

declare(strict_types=1);

use App\Actions\Applications\GetApplications;
use App\Crm\Deals\Enum\DealListView;
use App\Enums\Applications\ProductType;
use App\Enums\LenderSlug;
use App\Models\Application\Application;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Applications', 'ApplicationFiltering');

beforeEach(function () {
    $this->action = $this->app->get(GetApplications::class);

    $this->gam = $this->resolveActor('group_app_manager');
    $this->user = $this->resolveActor('user');

    $this->businessApplications = Application::factory()
        ->for($this->gam, 'owner')
        ->commercialEntity()
        ->createMany(5);

    $this->businessApplications->each(function (Application $application) {
        $application->loan->update([
            'product_type' => ProductType::ChattelMortgageSSA->value,
        ]);
    });

    $this->travel(5)->days(function () {
        $this->individualConsumerApplications = Application::factory()
            ->for($this->gam, 'owner')
            ->consumerIndividual()
            ->submitted()
            ->createMany(2);

        $this->individualConsumerApplications->each(function (Application $application) {
            $application->loan->update([
                'product_type' => ProductType::ConsumerLoan->value,
            ]);
        });
    });

    $this->travel(10)->days(function () {
        $this->individualBusinessApplications = Application::factory()
            ->for($this->user, 'owner')
            ->commercialSoleTrader()
            ->approved()
            ->createMany(5);

        $this->individualBusinessApplications->each(function (Application $application) {
            $application->loan->update([
                'product_type' => ProductType::ChattelMortgageSSA->value,
            ]);
        });
    });

    $this->travel(20)->days(function () {
        $this->commercialApplications = Application::factory()
            ->for($this->user, 'owner')
            ->review()
            ->withLoan()
            ->commercialLending()
            ->createMany(3);
    });
});

it('returns all applications', function () {
    expect($this->action->__invoke(
        user: $this->gam,
    )->count())->toBe(15);
});

it('can filter by statuses', function () {
    expect($this->action->__invoke(
        user: $this->gam,
        statuses: [ApplicationStatus::new()->value],
    )->count())->toBe(5);
});

it('will only show self owned applications for user with base permissions', function () {
    expect($this->action->__invoke(
        user: $this->user,
    )->count())->toBe(8);
});

it('will filter for commercial only applications', function () {
    expect($this->action->__invoke(
        user: $this->gam,
        filterCommercial: true,
    )->count())->toBe(3);
});

it('will filter for different product types combinations', function (array $productTypes, int $expectedCount) {
    expect($this->action->__invoke(
        user: $this->gam,
        productTypes: $productTypes,
    )->count())->toBe($expectedCount);
})->with([
    'Individual consumer applications' => [
        [ProductType::ConsumerLoan],
        2,
    ],
    'Business applications' => [
        [ProductType::ChattelMortgageSSA],
        10,
    ],
    'Combination of applications product types' => [
        [ProductType::ChattelMortgageSSA, ProductType::ConsumerLoan],
        12,
    ],
]);

it('will filter for different product types combinations including commercial applications', function () {
    expect($this->action->__invoke(
        user: $this->gam,
        productTypes: [ProductType::ChattelMortgageSSA, ProductType::ConsumerLoan],
        filterCommercial: true,
    )->count())->toBe(15);
});

it('can filter applications by name', function () {
    expect($this->action->__invoke(
        user: $this->user,
        nameFilter: 'Jane Smith',
    )->count())->toBe(5);
});

it('can filter applications by enquiry reference', function () {
    $application = $this->businessApplications->first();
    $application->update(['enquiry_reference' => 'ENQ-12345']);

    $results = $this->action->__invoke(
        user: $this->gam,
        nameFilter: 'ENQ-12345',
    );

    expect($results)
        ->toHaveCount(1)
        ->first()->id->toBe($application->id);
});

it('can filter applications by different statuses', function (array $statuses, int $expectedCount) {
    expect($this->action->__invoke(
        user: $this->gam,
        statuses: $statuses,
    )->count())->toBe($expectedCount);
})->with([
    'New' => [
        fn () => [ApplicationStatus::new()->value],
        5,
    ],
    'Review' => [
        fn () => [ApplicationStatus::review()->value],
        3,
    ],
    'Submitted' => [
        fn () => [ApplicationStatus::submitted()->value],
        2,
    ],
    'Approved' => [
        fn () => [ApplicationStatus::approved()->value],
        5,
    ],
    'Submitted, Approved + Review' => [
        fn () => [ApplicationStatus::submitted()->value, ApplicationStatus::approved()->value, ApplicationStatus::review()->value],
        10,
    ],
    'All statuses' => [
        fn () => [ApplicationStatus::submitted()->value, ApplicationStatus::approved()->value, ApplicationStatus::review()->value, ApplicationStatus::draft()->value, ApplicationStatus::new()->value],
        15,
    ],
]);

it('can filter applications by minimum loan amount', function () {
    expect($this->action->__invoke(
        user: $this->gam,
        requiredLoanAmountMin: 30000,
    )->count())->toBe(12);

    expect($this->action->__invoke(
        user: $this->gam,
        requiredLoanAmountMin: 50000,
    )->count())->toBe(7);
});

it('can filter applications by maximum loan amount', function () {
    expect($this->action->__invoke(
        user: $this->gam,
        requiredLoanAmountMax: 40000,
    )->count())->toBe(5);

    expect($this->action->__invoke(
        user: $this->gam,
        requiredLoanAmountMax: 200000,
    )->count())->toBe(12);
});

it('can filter applications by loan amount range', function () {
    expect($this->action->__invoke(
        user: $this->gam,
        requiredLoanAmountMin: 0,
        requiredLoanAmountMax: 40000,
    )->count())->toBe(5);

    expect($this->action->__invoke(
        user: $this->gam,
        requiredLoanAmountMin: 30000,
        requiredLoanAmountMax: 50000,
    )->count())->toBe(5);

    expect($this->action->__invoke(
        user: $this->gam,
        requiredLoanAmountMin: 60000,
        requiredLoanAmountMax: 200000,
    )->count())->toBe(7);
});

it('can filter applications by lender', function (array $lenders, int $expectedCount) {
    Application::factory()->for($this->user, 'owner')
        ->withLoanSelectedLenderPlenti()
        ->createMany(2);

    Application::factory()->for($this->user, 'owner')
        ->withLoanSelectedLenderPepperConsumer()
        ->createMany(3);

    Application::factory()->for($this->user, 'owner')
        ->withLoan([
            'actual_lender_id' => Lender::where('slug', LenderSlug::Other)->value('id'),
            'other_lender_name' => 'Bank of High Charity',
        ])
        ->createMany(5);

    expect($this->action->__invoke(
        user: $this->user,
        lenders: $lenders,
    )->count())->toBe($expectedCount);
})->with([
    'Filter by Plenti' => [
        fn () => [Lender::where('slug', LenderSlug::Plenti)->value('id')],
        2,
    ],
    'Filter by Pepper' => [
        fn () => [Lender::where('slug', LenderSlug::Pepper)->value('id')],
        3,
    ],
    'Filter by Other lender' => [
        fn () => [Lender::where('slug', LenderSlug::Other)->value('id')],
        5,
    ],
    'Filter by multiple lenders' => [
        fn () => [
            Lender::where('slug', LenderSlug::Pepper)->value('id'),
            Lender::where('slug', LenderSlug::Other)->value('id'),
        ],
        8,
    ],
]);

it('can filter applications by owner users', function () {
    expect($this->action->__invoke(
        user: $this->gam,
        ownerUsers: [$this->user->id],
    )->count())->toBe(8);

    expect($this->action->__invoke(
        user: $this->gam,
        ownerUsers: [$this->gam->id],
    )->count())->toBe(7);

    expect($this->action->__invoke(
        user: $this->gam,
        ownerUsers: [$this->user->id,  $this->gam->id],
    )->count())->toBe(15);
});

it('can filter applications by date from', function () {
    expect($this->action->__invoke(
        user: $this->gam,
        dateFrom: now()->addDays(5),
    )->count())->toBe(10);

    expect($this->action->__invoke(
        user: $this->gam,
        dateFrom: now()->addDays(10),
    )->count())->toBe(8);

    expect($this->action->__invoke(
        user: $this->gam,
        dateFrom: now()->addDays(15),
    )->count())->toBe(3);
});

it('can filter applications by date to', function () {
    expect($this->action->__invoke(
        user: $this->gam,
        dateTo: now()->addDays(5),
    )->count())->toBe(7);

    expect($this->action->__invoke(
        user: $this->gam,
        dateTo: now()->addDays(10),
    )->count())->toBe(12);

    expect($this->action->__invoke(
        user: $this->gam,
        dateTo: now()->addDays(30),
    )->count())->toBe(15);
});

it('can filter applications by date range', function () {
    expect($this->action->__invoke(
        user: $this->gam,
        dateTo: now()->addDays(15),
        dateFrom: now()->addDays(2),
    )->count())->toBe(7);

    expect($this->action->__invoke(
        user: $this->gam,
        dateTo: now()->addDays(30),
        dateFrom: now(),
    )->count())->toBe(15);

    expect($this->action->__invoke(
        user: $this->gam,
        dateTo: now()->addDays(30),
        dateFrom: now()->addDays(10),
    )->count())->toBe(8);
});

it('can combine multiple filters', function () {
    expect($this->action->__invoke(
        user: $this->gam,
        statuses: [ApplicationStatus::approved()->value],
        requiredLoanAmountMin: 20000,
        requiredLoanAmountMax: 60000,
        dateFrom: now()->addDays(7),
        ownerUsers: [$this->user->id],
    )->count())->toBe(5);
});

it('handles pagination correctly', function () {
    $result = $this->action->__invoke(
        user: $this->gam,
        page: 1,
        perPage: 5,
    );

    expect($result)
        ->count()->toBe(5)
        ->total()->toBe(15)
        ->currentPage()->toBe(1)
        ->lastPage()->toBe(3);
});

it('handles filtering for an owner when the request user can access to all users', function () {
    Application::factory()
        ->has(Loan::factory())
        ->owned($this->gam)
        ->consumerIndividual()
        ->submitted()
        ->createMany(2);

    $result = $this->action->__invoke(
        user: $this->resolveActor('admin'),
        ownerUsers: [$this->user->id],
    );

    expect($result)
        ->toHaveCount(8)
        ->where('owner_user_id', 8)->toHaveCount(8);

    expect($this->action->__invoke(
        user: $this->resolveActor('admin'),
        perPage: 20
    ))->toHaveCount(17);
});

it('excludes archived applications', function () {
    Application::factory()
        ->for($this->gam, 'owner')
        ->withLoan()
        ->consumerIndividual()
        ->draft()
        ->createMany(3)
        ->each(fn (Application $application) => $application->update(['archived_at' => now()]));

    expect($this->action->__invoke(
        user: $this->gam,
    )->total())->toBe(15);
});

describe('my new filter', function () {
    it('returns only new applications owned by the requesting user', function () {
        $result = $this->action->__invoke(
            user: $this->gam,
            view: DealListView::MyNew,
        );

        expect($result)
            ->toHaveCount(5)
            ->each(fn ($application) => $application
                ->owner_user_id->toBe($this->gam->id)
                ->status->value->toBe(ApplicationStatus::new()->value)
            );
    });

    it('returns empty when the user has no new applications', function () {
        $result = $this->action->__invoke(
            user: $this->user,
            view: DealListView::MyNew,
        );

        expect($result)->toHaveCount(0);
    });

    it('can combine with other filters', function () {
        // Create additional new applications for gam with a different product type
        $this->travel(15)->days(function () {
            Application::factory()
                ->for($this->gam, 'owner')
                ->consumerIndividual()
                ->createMany(2)
                ->each(fn (Application $application) => $application->loan->update([
                    'product_type' => ProductType::ConsumerLoan->value,
                ]));
        });

        // Without product filter: 5 original + 2 new = 7
        expect($this->action->__invoke(
            user: $this->gam,
            view: DealListView::MyNew,
        ))->toHaveCount(7);

        // With product filter: only the 2 consumer loan ones
        expect($this->action->__invoke(
            user: $this->gam,
            view: DealListView::MyNew,
            productTypes: [ProductType::ConsumerLoan],
        ))->toHaveCount(2);
    });
});

describe('my review filter', function () {
    it('returns only review applications owned by the requesting user', function () {
        $result = $this->action->__invoke(
            user: $this->user,
            view: DealListView::MyReview,
        );

        expect($result)
            ->toHaveCount(3)
            ->each(fn ($application) => $application
                ->owner_user_id->toBe($this->user->id)
                ->status->value->toBe(ApplicationStatus::review()->value)
            );
    });

    it('returns empty when the user has no review applications', function () {
        $result = $this->action->__invoke(
            user: $this->gam,
            view: DealListView::MyReview,
        );

        expect($result)->toHaveCount(0);
    });

    it('can combine with other filters', function () {
        $this->travel(25)->days(function () {
            Application::factory()
                ->for($this->user, 'owner')
                ->review()
                ->consumerIndividual()
                ->createMany(2)
                ->each(fn (Application $application) => $application->loan->update([
                    'product_type' => ProductType::ConsumerLoan->value,
                ]));
        });

        // Without product filter: 3 original + 2 new = 5
        expect($this->action->__invoke(
            user: $this->user,
            view: DealListView::MyReview,
        ))->toHaveCount(5);

        // With product filter: only the 2 consumer loan ones
        expect($this->action->__invoke(
            user: $this->user,
            view: DealListView::MyReview,
            productTypes: [ProductType::ConsumerLoan],
        ))->toHaveCount(2);
    });
});

describe('my submitted filter', function () {
    it('returns only submitted applications owned by the requesting user', function () {
        $result = $this->action->__invoke(
            user: $this->gam,
            view: DealListView::MySubmitted,
        );

        expect($result)
            ->toHaveCount(2)
            ->each(fn ($application) => $application
                ->owner_user_id->toBe($this->gam->id)
                ->status->value->toBe(ApplicationStatus::submitted()->value)
            );
    });

    it('returns empty when the user has no submitted applications', function () {
        $result = $this->action->__invoke(
            user: $this->user,
            view: DealListView::MySubmitted,
        );

        expect($result)->toHaveCount(0);
    });

    it('can combine with other filters', function () {
        // Create additional submitted applications for gam with a different product type
        $this->travel(15)->days(function () {
            Application::factory()
                ->for($this->gam, 'owner')
                ->commercialEntity()
                ->submitted()
                ->createMany(2)
                ->each(fn (Application $application) => $application->loan->update([
                    'product_type' => ProductType::ChattelMortgageSSA->value,
                ]));
        });

        // Without product filter: 2 original + 2 new = 4
        expect($this->action->__invoke(
            user: $this->gam,
            view: DealListView::MySubmitted,
        ))->toHaveCount(4);

        // With product filter: only the 2 original consumer loan ones
        expect($this->action->__invoke(
            user: $this->gam,
            view: DealListView::MySubmitted,
            productTypes: [ProductType::ConsumerLoan],
        ))->toHaveCount(2);
    });
});

describe('my approved filter', function () {
    it('returns only approved applications owned by the requesting user', function () {
        $result = $this->action->__invoke(
            user: $this->user,
            view: DealListView::MyApproved,
        );

        expect($result)
            ->toHaveCount(5)
            ->each(fn ($application) => $application
                ->owner_user_id->toBe($this->user->id)
                ->status->value->toBe(ApplicationStatus::approved()->value)
            );
    });

    it('returns empty when the user has no approved applications', function () {
        $result = $this->action->__invoke(
            user: $this->gam,
            view: DealListView::MyApproved,
        );

        expect($result)->toHaveCount(0);
    });

    it('can combine with other filters', function () {
        // Create additional approved applications for user with a different product type
        $this->travel(15)->days(function () {
            Application::factory()
                ->for($this->user, 'owner')
                ->consumerIndividual()
                ->approved()
                ->createMany(2)
                ->each(fn (Application $application) => $application->loan->update([
                    'product_type' => ProductType::ConsumerLoan->value,
                ]));
        });

        // Without product filter: 5 original + 2 new = 7
        expect($this->action->__invoke(
            user: $this->user,
            view: DealListView::MyApproved,
        ))->toHaveCount(7);

        // With product filter: only the 2 consumer loan ones
        expect($this->action->__invoke(
            user: $this->user,
            view: DealListView::MyApproved,
            productTypes: [ProductType::ConsumerLoan],
        ))->toHaveCount(2);
    });
});

describe('my settlements filter', function () {
    it('returns only settled applications owned by the requesting user', function () {
        $this->travel(25)->days(function () {
            Application::factory()
                ->for($this->user, 'owner')
                ->consumerIndividual()
                ->settled()
                ->createMany(3);
        });

        $result = $this->action->__invoke(
            user: $this->user,
            view: DealListView::MySettlements,
        );

        expect($result)
            ->toHaveCount(3)
            ->each(fn ($application) => $application
                ->owner_user_id->toBe($this->user->id)
                ->status->value->toBe(ApplicationStatus::closedWon()->value)
            );
    });

    it('returns empty when the user has no settled applications', function () {
        $result = $this->action->__invoke(
            user: $this->gam,
            view: DealListView::MySettlements,
        );

        expect($result)->toHaveCount(0);
    });

    it('can combine with other filters', function () {
        $this->travel(15)->days(function () {
            Application::factory()
                ->for($this->user, 'owner')
                ->consumerIndividual()
                ->settled()
                ->createMany(2)
                ->each(fn (Application $application) => $application->loan->update([
                    'product_type' => ProductType::ConsumerLoan->value,
                ]));
        });

        $this->travel(20)->days(function () {
            Application::factory()
                ->for($this->user, 'owner')
                ->commercialEntity()
                ->settled()
                ->createMany(3)
                ->each(fn (Application $application) => $application->loan->update([
                    'product_type' => ProductType::ChattelMortgageSSA->value,
                ]));
        });

        // Without product filter: 2 + 3 = 5
        expect($this->action->__invoke(
            user: $this->user,
            view: DealListView::MySettlements,
        ))->toHaveCount(5);

        // With product filter: only the 2 consumer loan ones
        expect($this->action->__invoke(
            user: $this->user,
            view: DealListView::MySettlements,
            productTypes: [ProductType::ConsumerLoan],
        ))->toHaveCount(2);
    });
});

describe('recently viewed filter', function () {
    it('returns only applications the user has recently viewed', function () {
        // Create activity log entries for the user viewing some applications
        $viewedApplications = $this->businessApplications->take(3);

        foreach ($viewedApplications as $application) {
            activity()
                ->event('viewed')
                ->performedOn($application)
                ->causedBy($this->gam)
                ->log('Application viewed');
        }

        $result = $this->action->__invoke(
            user: $this->gam,
            view: DealListView::RecentlyViewed,
        );

        expect($result)
            ->toHaveCount(3)
            ->pluck('id')->toArray()->toEqual($viewedApplications->pluck('id')->toArray());
    });

    it('orders results by most recently viewed first', function () {
        $applications = $this->businessApplications->take(3);

        // View in a specific order with time gaps
        foreach ($applications as $index => $application) {
            $this->travel($index)->minutes();
            activity()
                ->event('viewed')
                ->performedOn($application)
                ->causedBy($this->gam)
                ->log('Application viewed');
        }

        $result = $this->action->__invoke(
            user: $this->gam,
            view: DealListView::RecentlyViewed,
        );

        // Should be in reverse order (most recent first)
        expect($result->pluck('id')->toArray())
            ->toEqual($applications->reverse()->pluck('id')->toArray());
    });

    it('excludes views older than 90 days', function () {
        $recentApplication = $this->businessApplications->first();
        $oldApplication = $this->businessApplications->last();

        // Recent view
        activity()
            ->event('viewed')
            ->performedOn($recentApplication)
            ->causedBy($this->gam)
            ->log('Application viewed');

        // Old view (91 days ago)
        $this->travel(-91)->days();
        activity()
            ->event('viewed')
            ->performedOn($oldApplication)
            ->causedBy($this->gam)
            ->log('Application viewed');
        $this->travelBack();

        $result = $this->action->__invoke(
            user: $this->gam,
            view: DealListView::RecentlyViewed,
        );

        expect($result)
            ->toHaveCount(1)
            ->first()->id->toBe($recentApplication->id);
    });

    it('only includes views from the requesting user', function () {
        $application = $this->businessApplications->first();

        // View by GAM user
        activity()
            ->event('viewed')
            ->performedOn($application)
            ->causedBy($this->gam)
            ->log('Application viewed');

        // View by different user
        activity()
            ->event('viewed')
            ->performedOn($this->businessApplications->last())
            ->causedBy($this->user)
            ->log('Application viewed');

        $result = $this->action->__invoke(
            user: $this->gam,
            view: DealListView::RecentlyViewed,
        );

        expect($result)
            ->toHaveCount(1)
            ->first()->id->toBe($application->id);
    });

    it('returns empty results when user has not viewed any applications', function () {
        $result = $this->action->__invoke(
            user: $this->gam,
            view: DealListView::RecentlyViewed,
        );

        expect($result)->toHaveCount(0);
    });

    it('limits recently viewed to 200 applications', function () {
        // Create 210 applications
        $extraApplications = Application::factory()
            ->for($this->gam, 'owner')
            ->consumerIndividual()
            ->createMany(210);

        // View all of them
        foreach ($extraApplications as $application) {
            activity()
                ->event('viewed')
                ->performedOn($application)
                ->causedBy($this->gam)
                ->log('Application viewed');
        }

        $result = $this->action->__invoke(
            user: $this->gam,
            view: DealListView::RecentlyViewed,
            perPage: 250,
        );

        // Should be limited to 200
        expect($result->total())->toBe(200);
    });

    it('can combine recently viewed with other filters', function () {
        // View some applications
        foreach ($this->businessApplications as $application) {
            activity()
                ->event('viewed')
                ->performedOn($application)
                ->causedBy($this->gam)
                ->log('Application viewed');
        }

        foreach ($this->individualConsumerApplications as $application) {
            activity()
                ->event('viewed')
                ->performedOn($application)
                ->causedBy($this->gam)
                ->log('Application viewed');
        }

        $result = $this->action->__invoke(
            user: $this->gam,
            view: DealListView::RecentlyViewed,
            statuses: [ApplicationStatus::new()->value],
        );

        expect($result)->toHaveCount(5);
    });
});

describe('my committed filter', function () {
    beforeEach(function () {
        $this->travel(25)->days(function () {
            $this->committedApplications = Application::factory()
                ->for($this->user, 'owner')
                ->committed()
                ->consumerIndividual()
                ->createMany(4);

            $this->committedApplications->each(fn (Application $application) => $application->loan->update([
                'product_type' => ProductType::ConsumerLoan->value,
            ]));
        });
    });

    it('returns only committed applications owned by the requesting user', function () {
        $result = $this->action->__invoke(
            user: $this->user,
            view: DealListView::MyCommitted,
        );

        expect($result)
            ->toHaveCount(4)
            ->each(fn ($application) => $application
                ->owner_user_id->toBe($this->user->id)
                ->status->value->toBe(ApplicationStatus::committed()->value)
            );
    });

    it('returns empty when the user has no committed applications', function () {
        $result = $this->action->__invoke(
            user: $this->gam,
            view: DealListView::MyCommitted,
        );

        expect($result)->toHaveCount(0);
    });

    it('can combine with other filters', function () {
        $this->travel(30)->days(function () {
            Application::factory()
                ->for($this->user, 'owner')
                ->committed()
                ->commercialEntity()
                ->createMany(2)
                ->each(fn (Application $application) => $application->loan->update([
                    'product_type' => ProductType::ChattelMortgageSSA->value,
                ]));
        });

        // Without product filter: 4 original + 2 new = 6
        expect($this->action->__invoke(
            user: $this->user,
            view: DealListView::MyCommitted,
        ))->toHaveCount(6);

        // With product filter: only the 4 consumer loan ones
        expect($this->action->__invoke(
            user: $this->user,
            view: DealListView::MyCommitted,
            productTypes: [ProductType::ConsumerLoan],
        ))->toHaveCount(4);
    });
});
