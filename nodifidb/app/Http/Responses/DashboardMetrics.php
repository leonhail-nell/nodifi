<?php

namespace App\Http\Responses;

use App\DataTransferObjects\Dashboard;
use App\DataTransferObjects\Dashboard\Metric;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;

class DashboardMetrics implements Responsable
{
    public const DEFAULT_INTERVAL = 1;

    public const DEFAULT_UNIT = 'year';

    private array $calculations;

    private int $interval;

    private string $unit;

    public function __construct(
        protected Request $request,
    ) {
        $this->interval = $this->request->input('data.interval') ?: static::DEFAULT_INTERVAL;
        $this->unit = $this->request->input('data.unit') ?: static::DEFAULT_UNIT;

        $this->calculations = $this->calculateMetrics();
    }

    public function toResponse($request): JsonResponse
    {
        return response()->json([
            'data' => Dashboard::make([
                'greeting' => sprintf('Welcome %s!', $this->request->user()->preferred_name ?: $this->request->user()->first_name),
                'metrics' => $this->gatherMetrics(),
                'pipeline' => $this->gatherPipeline(),
            ])->toArray(),
        ]);
    }

    private function calculateMetrics(): array
    {
        return Cache::remember(
            "dashboard-metrics:{$this->request->user()->id}:{$this->interval}.{$this->unit}",
            Date::now()->addMinutes(30),
            function (): array {
                $daysCondition = Date::today()
                    ->sub(sprintf('%d %s', $this->interval, $this->unit))
                    ->format('Y-m-d');

                $calculations = $this->request->user()->ownedApplications()
                    ->selectRaw('count(case when created_at >= ? and archived_at IS NULL then 1 end) as applications', [$daysCondition])
                    ->selectRaw("count(case when created_at >= ? and status = 'Closed - Won' and archived_at IS NULL then 1 end) as settlements", [$daysCondition])
                    ->selectRaw("count(case when created_at >= ? and status = 'Review' and archived_at IS NULL then 1 end) as review", [$daysCondition])
                    ->selectRaw("count(case when created_at >= ? and status = 'Submitted' and archived_at IS NULL then 1 end) as submitted", [$daysCondition])
                    ->selectRaw("count(case when created_at >= ? and status = 'Approved' and archived_at IS NULL then 1 end) as approved", [$daysCondition])
                    ->selectRaw("count(case when created_at >= ? and status = 'Committed' and archived_at IS NULL then 1 end) as committed", [$daysCondition])
                    ->first()
                    ->toArray ?: $this->defaults();

                return array_merge($calculations, [
                    'conversions' => $calculations['applications']
                        ? round(($calculations['settlements'] / $calculations['applications']) * 100, 1).'%'
                        : '0%',
                ]);
            }
        );
    }

    private function defaults(): array
    {
        return [
            'applications' => 0,
            'settlements' => 0,
            'conversions' => '0%',
            'review' => 0,
            'submitted' => 0,
            'approved' => 0,
            'committed' => 0,
        ];
    }

    private function toMetric($metric): Metric
    {
        return new Metric([
            'interval' => [
                'interval' => $this->interval,
                'unit' => $this->unit,
            ],
            'label' => $metric,
        ]);
    }

    private function gatherMetrics(): array
    {
        return collect($this->calculations)
            ->filter(fn ($value, $key) => in_array($key, [
                'applications',
                'settlements',
                'conversions',
            ]))
            ->map(fn ($metric) => $this->toMetric($metric))
            ->toArray();
    }

    private function gatherPipeline(): array
    {
        return collect($this->calculations)
            ->filter(fn ($value, $key) => in_array($key, [
                'review',
                'submitted',
                'approved',
                'committed',
            ]))
            ->map(fn ($metric) => $this->toMetric($metric))
            ->toArray();
    }
}
