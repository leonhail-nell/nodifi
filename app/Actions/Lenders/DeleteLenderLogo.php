<?php

declare(strict_types=1);

namespace App\Actions\Lenders;

use App\Models\Application\Lender;
use Illuminate\Support\Facades\Storage;

class DeleteLenderLogo
{
    public function __invoke(Lender $lender): bool
    {
        $path = $lender->logo_url;

        if (blank($path)) {
            return true;
        }

        $result = Storage::delete($path);

        if ($result) {
            $lender->logo_url = null;
            $lender->save();
        }

        return $result;
    }
}
