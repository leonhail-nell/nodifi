<?php

namespace App\Http\Controllers\Api;

use App\Enums\LenderSlug;
use App\Enums\MyCRM;
use App\Http\Requests\MyCRM\UpdateApplicationRequest;
use App\Http\Resources\MyCrm\Application as ApplicationResource;
use App\Models\Application\Application;
use App\Models\Application\Kind;
use App\Models\Application\Lender;
use App\Models\Application\Purchase;
use App\Nodifi\CalculationEngine;
use App\Nodifi\Enum\Values\ApplicationStatus;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MyCrmApplicationController
{
    public function index(Request $request)
    {
        abort_unless($request->headers->contains('Accept', 'application/schema+json'), Response::HTTP_NOT_FOUND);

        return response()->json(
            data: Storage::disk('schemas')->json('mycrm/application.json'),
            headers: ['Content-Type' => 'application/schema+json']
        );
    }

    public function show(Request $request, Application $application)
    {
        $application->load(['purchases.kind.parent', 'loan', 'creditOfficer', 'purchases']);

        throw_if(
            is_null($application->loan),
            ValidationException::withMessages([
                'application' => 'Application integrity check failed (Missing Loan)',
            ]),
        );

        Gate::allowIf(
            $application->accessible('read', $request->user()),
            'You do not have permission to access this resource.',
        );

        return ApplicationResource::make($application);
    }

    // This will be short lived, as MyCRM will be using Nodifi as the source of truth (reading directly from our API and using our frontend components
    // for the asset deal by the end of T2 (Febuary 2024), this is a temporary endpoint to allow them to keep our record up to date
    public function update(UpdateApplicationRequest $request, Application $application)
    {
        Gate::allowIf(
            $application->accessible('update', $request->user()),
            'You do not have permission to access this resource.',
        );

        $application->load(['loan', 'purchases']);
        $status = ApplicationStatus::tryFrom($request->json('data.status'));

        $data = collect([
            'approval_date' => $request->json('data.approval-date'),
            'settlement_date' => $status?->isClosedWon() ? ($request->json('data.settlement-date') ?: Date::today()) : null,
            'submitted_to_lender_date' => $request->json('data.submitted-date'),
            'closed_reason' => MyCRM\ClosedReason::tryFrom($request->json('data.closed-reason'))?->toNodifi(),
            'status' => $status,
        ])->mergeWhen(
            $request->json('data.owner-user-id'),
            ['owner_user_id' => $request->json('data.owner-user-id')]
        )->toArray();

        $application->forceFill($data)->save();

        $application->loan->forceFill(collect([
            'actual_broker_commission_inc_gst' => $request->json('data.brokerage'),
            'actual_broker_fee' => $request->json('data.origination-fee'),
            'actual_bank_fees' => $request->json('data.lender-fees'),
            'actual_base_rate' => $request->json('data.base-rate'),
            'actual_writing_rate' => $request->json('data.writing-rate'),
            'actual_payment_terms' => $request->json('data.repayment-terms'),
            'lead_purpose' => $request->json('data.purpose'),
            'actual_total_amount_financed' => $request->json('data.loan-amount'),
            'actual_monthly_payments' => $request->json('data.repayment-amount'),
            'actual_payment_frequency' => $request->json('data.repayment-frequency'),
            'actual_term_months' => $request->json('data.loan-term'),
            'actual_partner_split' => $request->json('data.referrer-comission'),
            'estimated_settlement' => ! $status?->isClosedWon() ?
                $request->json('data.settlement-date') : $application->loan?->estimated_settlement,
        ])->filter()->merge([
            'actual_lender_id' => ($lender = Lender::firstWhere('slug', $request->json('data.lender')))?->id,
            'other_lender_name' => $lender?->slug === LenderSlug::Other->value ? $request->json('data.lender-other') : null,
            'actual_lender_reference' => $request->json('data.lender-reference'),
        ])->all())->save();

        collect($request->json('data.purchases'))
            ->map(fn (array $purchase) => $application->purchases()->save(
                Purchase::updateOrCreate(
                    ['id' => data_get($purchase, 'id')],
                    collect([
                        'kind_id' => Kind::firstWhere([
                            'name' => data_get($purchase, 'security-type'),
                            'resource' => 'purchases',
                        ])?->id,
                        'purchase_price' => data_get($purchase, 'price'),
                        'description' => data_get($purchase, 'description'),
                    ])->filter()->all()
                )
            ));

        $application->save();
        CalculationEngine::calculateValuesInApplication($application);

        return ApplicationResource::make($application->refresh());
    }
}
