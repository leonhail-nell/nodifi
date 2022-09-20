<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\App;
use Exception;
use App\Nodifi\Lenders\Contracts\SubmitsApplications;
use App\Nodifi\Enum\Values\LenderSubmissionStatus;
use App\Models\Application\Lender;
use App\Models\Application\Application;
use App\Jobs\LenderSubmitApplication as LenderSubmitApplicationJob;
use App\Http\Controllers\Controller;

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
        if (blank($lenderName = $this->identifyLender())) {
            return;
        }

        $lenderClass = self::LENDERS_PATH.str_replace(' ', '', $lenderName).'\\'.$this->class;

        if (! class_exists($lenderClass)) {
            return;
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
            return array($this->lenderSlug => $lenderRes);
        }

    }

    private function submitLenderApplication($lenderClass): void
    {
        $lenderSubmission = $this->application->getActiveLenderSubmissionFromLenderSlug($this->lenderSlug);
        
        if ($this->application->target->isAssister()) {
            
            try{
                LenderSubmitApplicationJob::dispatchNow($this->application, $this->lenderSlug, $lenderClass);
            } catch (Exception $e) {
                $lenderSubmission->update([
                    'status' => LenderSubmissionStatus::lenderSubmissionFailed(),
                ]);
                
                logger('Failed to submit application to lender', [
                    'application' => $this->application->guid,
                    'lender' => $this->lenderSlug,
                    'reason' => $e->getMessage().' on line '. data_get($e->getTrace(),'0.line').' of file '.data_get($e->getTrace(),'0.file'),
                ]);
            }
            
            return;
        }

        $lenderSubmission->update([
            'status' => LenderSubmissionStatus::lenderSubmissionDispatched(),
        ]);

        LenderSubmitApplicationJob::dispatch($this->application, $this->lenderSlug, $lenderClass);
    }

    private function identifyLender(): ?string
    {
        return Lender::fromQuoteAlgorithmSlug($this->lenderSlug)->name ?? null;
    }
}
