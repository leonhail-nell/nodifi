<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\App;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Models\Application\Lender;
use App\Models\Application\Application;
use App\Jobs\LenderSubmitApplication as LenderSubmitApplicationJob;
use App\Http\Controllers\Controller;
use App\Nodifi\Lenders\Contracts\SubmitsApplications;

class LenderApiController extends Controller
{
    private const LENDERS_PATH = 'App\Nodifi\Lenders\\';

    protected string $lenderSlug;

    protected Application $application;

    protected string $class;

    public function __construct(string $lenderSlug, Application $application, string $class = 'RunQuote')
    {
        $this->lenderSlug = $lenderSlug;
        $this->application = $application;
        $this->class = $class;
    }

    public function run()
    {
        $results = [];

        if (blank($lenderName = $this->identifyLender())) {
            return;
        }

        $lenderClass = self::LENDERS_PATH.str_replace(' ', '', $lenderName).'\\'.$this->class;

        if (! class_exists($lenderClass)) {
            return false;
        }

        if (in_array(SubmitsApplications::class, class_implements(($lenderClass)))) {
            $this->submitLenderApplication($lenderClass);

            return;
        }

        $lenderRes = App::make($lenderClass, [
            'application' => $this->application,
            'lenderSlug' => $this->lenderSlug,
        ])->run();

        if ($lenderRes) {
            $results[$this->lenderSlug] = $lenderRes;
        }

        return $results;
    }

    private function submitLenderApplication($lenderClass): void
    {
        if ($this->application->target->isAssister()) {
            LenderSubmitApplicationJob::dispatchNow($this->application, $this->lenderSlug, $lenderClass);

            return;
        }

        $lenderSubmission = $this->application->getActiveLenderSubmissionFromLenderSlug($this->lenderSlug);

        $lenderSubmission->update([
            'status' => LenderSubmissionStatus::lenderSubmissionDispatched()->value,
        ]);

        LenderSubmitApplicationJob::dispatch($this->application, $this->lenderSlug, $lenderClass);
    }

    private function identifyLender(): ?string
    {
        return Lender::fromQuoteAlgorithmSlug($this->lenderSlug)->name ?? null;
    }
}
