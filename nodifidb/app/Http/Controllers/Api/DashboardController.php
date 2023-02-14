<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    protected User $user;

    protected object $calculations;

    public function __construct(Request $request)
    {
        $this->user = User::findOrFail(data_get($request->data, 'user_id'));
    }

    public function metrics()
    {
        if (! $this->user->active) {
            return ['message' => 'Inactive User!'];
        }

        if (! $this->user->ownedApplications()->count()) {
            return ['message' => 'User has no existing Applications!'];
        }

        $this->calculateApplications();

        return response()->json($this->setResponseData());
    }

    private function setResponseData(): array
    {
        return [
            'data' => [
                'greetings' => 'Welcome '.($this->user->preferred_name ?: $this->user->first_name).'!',
                'metrics' => [
                    'applications' => [
                        'label' => $this->calculations->applications,
                        'interval' => [
                            'label' => '30 days',
                            'value' => '30',
                            'unit' => 'Days',
                        ],
                    ],
                    'settlements' => [
                        'label' => $this->calculations->settlements,
                        'interval' => [
                            'label' => '30 days',
                            'value' => '30',
                            'unit' => 'Days',
                        ],
                    ],
                    'conversion' => [
                        'label' => round(($this->calculations->settlements / $this->calculations->applications) * 100, 1).'%',
                        'interval' => [
                            'label' => '30 days',
                            'value' => '30',
                            'unit' => 'Days',
                        ],
                    ],
                ],
                'pipeline' => [
                    'review' => [
                        'label' => $this->calculations->review,
                        'interval' => [
                            'label' => '30 days',
                            'value' => '30',
                            'unit' => 'Days',
                        ],
                    ],
                    'submitted' => [
                        'label' => $this->calculations->submitted,
                        'interval' => [
                            'label' => '30 days',
                            'value' => '30',
                            'unit' => 'Days',
                        ],
                    ],
                    'approved' => [
                        'label' => $this->calculations->approved,
                        'interval' => [
                            'label' => '30 days',
                            'value' => '30',
                            'unit' => 'Days',
                        ],
                    ],
                    'committed' => [
                        'label' => $this->calculations->committed,
                        'interval' => [
                            'label' => '30 days',
                            'value' => '30',
                            'unit' => 'Days',
                        ],
                    ],
                ],
            ],
        ];
    }

    private function calculateApplications()
    {
        $daysCondition = today()->subDays(30)->format('Y-m-d');
        $expire = Carbon::now()->addMinutes(30);

        $this->calculations = Cache::remember('applications', $expire, function () use ($daysCondition) {
            return $this->user->ownedApplications()
                    ->selectRaw("count(case when created_at >= {$daysCondition} and archived_at IS NULL then 1 end)  as applications")
                    ->selectRaw("count(case when created_at >= {$daysCondition} and status = 'Closed - Won' and archived_at IS NULL then 1 end)  as settlements")
                    ->selectRaw("count(case when created_at >= {$daysCondition} and status = 'Review' and archived_at IS NULL then 1 end)  as review")
                    ->selectRaw("count(case when created_at >= {$daysCondition} and status = 'Submitted' and archived_at IS NULL then 1 end)  as submitted")
                    ->selectRaw("count(case when created_at >= {$daysCondition} and status = 'Approved' and archived_at IS NULL then 1 end)  as approved")
                    ->selectRaw("count(case when created_at >= {$daysCondition} and status = 'Committed' and archived_at IS NULL then 1 end)  as committed")
                    ->first();
        });
    }
}
