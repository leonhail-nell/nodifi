<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\LoanServiceabilityRequest;
use App\Models\Application\EventLog;
use App\Nodifi\Serviceability\Calculator\Acl;
use App\Nodifi\Serviceability\Calculator\Afs;
use App\Nodifi\Serviceability\Calculator\Ammf;
use App\Nodifi\Serviceability\Calculator\Finance1;
use App\Nodifi\Serviceability\Calculator\FirstMac;
use App\Nodifi\Serviceability\Calculator\Gedda;
use App\Nodifi\Serviceability\Calculator\Gla;
use App\Nodifi\Serviceability\Calculator\Latitude;
use App\Nodifi\Serviceability\Calculator\Liberty;
use App\Nodifi\Serviceability\Calculator\Macquarie;
use App\Nodifi\Serviceability\Calculator\Money3;
use App\Nodifi\Serviceability\Calculator\MoneyPlace;
use App\Nodifi\Serviceability\Calculator\NowFinance;
use App\Nodifi\Serviceability\Calculator\Pepper;
use App\Nodifi\Serviceability\Calculator\Plenti;
use App\Nodifi\Serviceability\Calculator\SocietyOne;
use App\Nodifi\Serviceability\Calculator\Wisr;
use App\Nodifi\Serviceability\DataTransferObjects\ServiceabilityInput;
use Illuminate\Http\JsonResponse;

class ServiceabilityCalculatorController
{
    /** @var array<class-string<\App\Nodifi\Serviceability\Calculator\Calculator>> */
    private array $calculators = [
        Acl::class,
        Afs::class,
        Ammf::class,
        Finance1::class,
        FirstMac::class,
        Gedda::class,
        Gla::class,
        Latitude::class,
        Liberty::class,
        Macquarie::class,
        Money3::class,
        MoneyPlace::class,
        NowFinance::class,
        Pepper::class,
        Plenti::class,
        SocietyOne::class,
        Wisr::class,
    ];

    public function __invoke(LoanServiceabilityRequest $request): JsonResponse
    {
        $input = ServiceabilityInput::fromRequest($request);

        EventLog::log('serviceability.request', $input->toArray());

        return response()->json([
            'data' => collect($this->calculators)
                ->map(fn ($calculator) => $calculator::make($input)->toArray())
                ->toArray(),
        ]);
    }
}
