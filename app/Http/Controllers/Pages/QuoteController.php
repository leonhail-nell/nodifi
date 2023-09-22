<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\Quotes\DeleteQuote;
use App\Actions\Quotes\ListQuotes;
use App\Actions\Users\GetAccessibleUsers;
use App\Enums\NotificationType;
use App\Features\Quote;
use App\Http\Requests\Pages\Quotes\ListQuotesRequest;
use App\Models\Application\QuoteSetting;
use Auth;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Laravel\Pennant\Feature;

class QuoteController
{
    public function index(
        ListQuotesRequest $request,
        ListQuotes $listQuotes,
        GetAccessibleUsers $getAccessibleUsers
    ) {
        abort_unless(Feature::active(Quote::class), 403);

        return Inertia::render('Quotes/ListQuotesPage', [
            'quotes' => fn () => $listQuotes($request),
            'users' => fn () => $getAccessibleUsers(Auth::user()),
        ]);
    }

    public function create(Request $request)
    {
        abort_unless(Feature::active(Quote::class), 403);

        return Inertia::render('Quotes/CreateQuotePage', [
            'nodifiCloudAccessToken' => $request->user()->createToken('embed')->accessToken,
        ]);
    }

    public function destroy(QuoteSetting $quote, DeleteQuote $deleteQuote)
    {
        abort_unless(Feature::active(Quote::class), 403);

        $deleteQuote($quote);

        return back()->withNotification(
            NotificationType::Success,
            'Quote Deleted.',
            'The quote has been successfully deleted.'
        );
    }
}
