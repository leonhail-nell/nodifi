<?php

declare(strict_types=1);

namespace App\BankStatements\Http\Controllers;

use App\Documents\Concerns\RendersImages;
use App\Models\Application\BankStatementRequest;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Vinkla\Hashids\Facades\Hashids;

class BankStatementsPageController
{
    use RendersImages;

    public function __invoke(string $hashId)
    {
        $bankStatement = BankStatementRequest::query()
            ->with(['application.owner', 'application.group'])
            ->where(['id' => Arr::first(Hashids::decode($hashId))])
            ->firstOrFail();

        $broker = $bankStatement->application?->owner;

        $group = $bankStatement->application?->group;

        return Inertia::render('BankStatements', [
            'brandColour' => $group->settings->theme->primaryColour ?? '#212121',
            'brandLogo' => $this->groupLogoUrl($group),
            'brokerName' => $broker->name ?? '',
            'brokerEmail' => $broker->email ?? '',
            'brokerPhone' => AustralianPhoneNumber::format($broker->phone ?? ''),
            'groupName' => $group->name ?? '',
            'groupEmail' => $group->email ?? '',
            'groupPhone' => AustralianPhoneNumber::format($group->phone ?? ''),
            'groupAddress' => $group->full_address ?? '',
            'isInvalid' => $bankStatement->is_expired || $bankStatement->is_revoked,
        ]);
    }
}
