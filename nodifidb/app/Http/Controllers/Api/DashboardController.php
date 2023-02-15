<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    protected object $calculations;

    protected string $unit;

    protected int $interval;

    protected array $metrics = [
        'applications',
        'settlements',
        'conversions',
    ];

    protected array $pipeline = [
        'review',
        'submitted',
        'approved',
        'committed',
    ];

    public function __construct(Request $request)
    {
        $this->unit = data_get($request->data, 'unit', 'days');
        $this->interval = data_get($request->data, 'interval', 30);
    }

    public function metrics()
    {
        $this->calculateApplications();

        return response()->json($this->setResponseData());
    }

    private function setResponseData(): array
    {
        return [
            'data' => [
                'greetings' => 'Welcome '.(auth()->user()->preferred_name ?: auth()->user()->first_name).'!',
                'metrics' => $this->encapsulate($this->metrics),
                'pipeline' => $this->encapsulate($this->pipeline),
            ],
        ];
    }

    private function calculateApplications()
    {
        $daysCondition = today()->subDays($this->interval)->format('Y-m-d');
        $expire = Carbon::now()->addMinutes(30);

        $this->calculations = Cache::remember('applications', $expire, function () use ($daysCondition) {
            return auth()->user()->ownedApplications()?->selectRaw("count(case when created_at >= {$daysCondition} and archived_at IS NULL then 1 end) as applications")
                    ->selectRaw("count(case when created_at >= {$daysCondition} and status = 'Closed - Won' and archived_at IS NULL then 1 end) as settlements")
                    ->selectRaw("count(case when created_at >= {$daysCondition} and status = 'Review' and archived_at IS NULL then 1 end) as review")
                    ->selectRaw("count(case when created_at >= {$daysCondition} and status = 'Submitted' and archived_at IS NULL then 1 end) as submitted")
                    ->selectRaw("count(case when created_at >= {$daysCondition} and status = 'Approved' and archived_at IS NULL then 1 end) as approved")
                    ->selectRaw("count(case when created_at >= {$daysCondition} and status = 'Committed' and archived_at IS NULL then 1 end) as committed")
                    ->first() ?: 0;
        });
    }

    private function encapsulate($arr)
    {
        return collect($arr)
                ->mapWithKeys(function ($key) {
                    $label = $this->calculations->$key;
                    if ($key == 'conversion') {
                        $label = round(($this->calculations->settlements / $this->calculations->applications) * 100, 1).'%';
                    }

                    return [
                        $key => [
                            'label' => $label ?: 0,
                            'interval' => [
                                'label' => $this->interval.' '.$this->unit,
                                'value' => $this->interval,
                                'unit' => ucfirst($this->unit),
                            ],
                        ],
                    ];
                })
                ->toArray();
    }
}
