<?php

declare(strict_types=1);

namespace App\Actions\Documents;

use App\Enums\Document;
use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use App\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class DocumentsForApplication
{
    use Makeable;

    /**
     * @return Illuminate\Support\Collection<array-key, App\Enums\Document>
     */
    public function __invoke(Application $application, ?User $user = null): Collection
    {
        $user = $user ?? Auth::user();

        return collect(Document::cases())
            ->filter(fn ($document) => $this->canGenerate($document, $application, $user))
            ->values();
    }

    public function canGenerate(Document $document, Application $application, User $user): bool
    {
        return match ($document) {
            Document::BestInterestDutyDocument => $this->canGenerateBid($user, $application),
            Document::CreditProposalDisclosureDocument => $this->canGenerateCpdd($user, $application),
            default => true
        };
    }

    public function canGenerateBid(User $user, Application $application): bool
    {
        return $user->userSetting->bid === 1
            && filled($application->bid);
    }

    public function canGenerateCpdd(User $user, Application $application): bool
    {
        return $user->userSetting->bid !== 1
            && filled($application->loan)
            && filled($application->creditProposalDisclosure);
    }
}
