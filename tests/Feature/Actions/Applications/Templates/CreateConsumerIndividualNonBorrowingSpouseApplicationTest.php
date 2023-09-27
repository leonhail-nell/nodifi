<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications\Templates;

use App\Actions\Applications\Templates\CreateConsumerIndividualNonBorrowingSpouseApplication;
use App\Enums\YesNo;
use App\Events\Application\Created as ApplicationCreated;
use App\Http\Requests\Pages\Applications\CreateApplicationTemplateRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Kinds\Part;
use App\Nodifi\Enum\Values\ApplicationType;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AssertsApplications;
use Tests\Concerns\InvokesActions;
use Tests\TenantedTestCase;

/**
 * @group CreateApplicationTemplates
 */
class CreateConsumerIndividualNonBorrowingSpouseApplicationTest extends TenantedTestCase
{
    use InvokesActions;
    use AssertsApplications;

    private CreateApplicationTemplateRequest $request;

    private User $user;

    public function setUp(): void
    {
        parent::setUp();

        Event::fake([
            ApplicationCreated::class,
        ]);

        $this->user = $this->resolveActor('admin');

        $this->app->bind('request', fn () => Request::create('/', 'POST', [
            'group_id' => $this->user->groups->first()->id,
            'owner_user_id' => $this->user->id,
            'template' => ApplicationType::consumerJoint(),
        ])->setUserResolver(fn () => $this->user));

        $this->request = $this->app->get(CreateApplicationTemplateRequest::class);
    }

    /** @test */
    public function it_creates_application()
    {
        $this->invokeAction(CreateConsumerIndividualNonBorrowingSpouseApplication::class, $this->request);

        /** @var Application $application */
        $application = Application::first();

        $partOne = $application->parts->get(0);
        $partTwo = $application->parts->get(1);

        $this->assertSame(Loan::individual()->value, $application->loan->kind_id);
        $this->assertSame(YesNo::No->value, $application->loan->finance_for_business_purposes);
        $this->assertSame(2, count($application->parts));
        $this->assertPart(
            $application,
            $partOne,
            'loans',
            $application->loan->id,
            'people',
            $application->people->get(0)->id,
            Part::applicant(),
            1
        );
        $this->assertPart(
            $application,
            $partTwo,
            'loans',
            $application->loan->id,
            'people',
            $application->people->get(1)->id,
            Part::nonBorrowingSpouse(),
            null
        );

        Event::assertDispatched(ApplicationCreated::class);
    }
}
