<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Controllers;

use App\BankStatements\Enums\StatementPeriod;
use App\Documents\Concerns\RendersImages;
use App\Features\BankStatementsInReact;
use App\Models\Application\BankStatementRequest;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;
use Vinkla\Hashids\Facades\Hashids;

class BankStatementsPageController
{
    use RendersImages;

    public function __invoke(string $hashId)
    {
        $bankStatement = BankStatementRequest::query()
            ->with(['application.owner', 'application.group'])
            ->where(['id' => Arr::first(Hashids::decode($hashId))])
            ->first();

        if (is_null($bankStatement)
            || $bankStatement->is_expired
            || $bankStatement->is_revoked
            || $bankStatement->is_completed) {
            return $this->invalidResponse();
        }

        if ($bankStatement->application?->owner?->features()->active(BankStatementsInReact::class)) {
            return view('nodifi');
        }

        $broker = $bankStatement->application?->owner;

        $group = $bankStatement->application?->group;

        $multibankIframeUrl = vsprintf('%s%s-%s', [
            config('services.bank_statements.multibank.iframe_url'),
            match ($bankStatement->statement_period) {
                StatementPeriod::NinetyDays => config('services.bank_statements.multibank.referral_code_90_days'),
                StatementPeriod::OneHundredAndEightyDays => config('services.bank_statements.multibank.referral_code_180_days'),
                StatementPeriod::ThreeHundredAndSixtyFiveDays => config('services.bank_statements.multibank.referral_code_365_days'),
            },
            $bankStatement->external_reference,
        ]);

        $centrelinkIframeUrl = vsprintf('%s%s-%s', [
            config('services.bank_statements.centrelink.iframe_url'),
            config('services.bank_statements.centrelink.referral_code'),
            $bankStatement->external_reference,
        ]);

        return Inertia::render('BankStatements', [
            'multibankIframeUrl' => $multibankIframeUrl,
            'centrelinkIframeUrl' => $centrelinkIframeUrl,
            'individuals' => $bankStatement
                ->individuals
                ->map->display_name,
            'businesses' => $bankStatement
                ->businesses
                ->map->display_name,
            'brandColour' => $group->settings->theme->primaryColour ?? '#009CDE',
            'brandLogo' => $this->groupPortalLogoUrl($group),
            'brokerName' => $broker->name ?? '',
            'brokerEmail' => $broker->email ?? '',
            'brokerPhone' => AustralianPhoneNumber::format($broker->phone ?? ''),
            'groupName' => $group->name ?? '',
            'groupEmail' => $group->email ?? '',
            'groupPhone' => AustralianPhoneNumber::format($group->phone ?? ''),
            'groupAddress' => $group->full_address ?? '',
            'isInvalid' => false,
        ]);
    }

    private function invalidResponse(): SymfonyResponse
    {
        return Inertia::render('BankStatements', [
            'multibankIframeUrl' => '',
            'centrelinkIframeUrl' => '',
            'individuals' => [],
            'businesses' => [],
            'brandColour' => '#009CDE',
            'brandLogo' => '',
            'brokerName' => '',
            'brokerEmail' => '',
            'brokerPhone' => '',
            'groupName' => '',
            'groupEmail' => '',
            'groupPhone' => '',
            'groupAddress' => '',
            'isInvalid' => true,
        ])
            ->toResponse(request())
            ->setStatusCode(404);
    }
}
