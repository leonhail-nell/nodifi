<?php

declare(strict_types=1);

use App\Enums\LenderSlug;
use App\Models\Application\Lender;
use App\Models\Application\Loan;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration
{
    public function up(): void
    {
        Loan::where('actual_lender_id', Lender::where('slug', 'dynamoney')->value('id'))->update([
            'actual_lender_id' => Lender::where('slug', 'grow')->value('id'),
        ]);

        if ($dynamoney = Lender::firstWhere('slug', 'dynamoney')) {
            $dynamoney->lenderQuoteAlgorithms()->delete();
            $dynamoney->delete();
        }

        if ($grow = Lender::firstWhere('slug', 'grow')) {
            $grow->lenderQuoteAlgorithms()->update([
                'slug' => 'nod-asset-dynamoney',
            ]);

            $grow->update([
                'name' => 'Dynamoney Limited',
                'slug' => LenderSlug::Dynamoney->value,
                'logo' => 'lender-logo-dynamoney',
                'business_name' => 'Dynamoney Funding Pty Ltd',
                'website_url' => 'www.dynamoney.com',
            ]);
        }

        Loan::where('actual_lender_quote_algorithm_slug', 'nod-asset-grow')->update([
            'actual_lender_quote_algorithm_slug' => 'nod-asset-dynamoney',
        ]);

        Loan::where('selected_lender_quote_algorithm_slug', 'nod-asset-grow')->update([
            'selected_lender_quote_algorithm_slug' => 'nod-asset-dynamoney',
        ]);
    }
};
