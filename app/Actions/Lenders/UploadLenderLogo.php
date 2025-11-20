<?php

declare(strict_types=1);

namespace App\Actions\Lenders;

use App\Models\Application\Lender;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UploadLenderLogo
{
    public function __construct(private DeleteLenderLogo $deleteLenderlogo) {}

    public function __invoke(UploadedFile $logo, Lender $lender): string|false
    {
        if (! $result = Storage::putFile("lenders/{$lender->id}/logos", $logo, ['visibility' => 'public'])) {
            return false;
        }

        if (filled($lender->logo_url)) {
            $this->deleteLenderlogo->__invoke($lender);
        }

        $lender->logo_url = $result;

        $lender->save();

        return $result;
    }
}
