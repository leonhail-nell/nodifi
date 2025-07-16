<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\Applications\GetSelectedRole;
use App\Actions\Applications\GetSubmissions;
use App\Actions\Applications\GetTotalSubmissions;
use App\Actions\Applications\ListApplications;
use App\Actions\Users\GetAccessibleUsers;
use App\Box\Box;
use App\Box\Enums\BoxScope;
use App\Box\Jobs\CreateFoldersForApplication;
use App\Concerns\GeneratesTokens;
use App\Data\Applications\ApplicationData;
use App\Data\Applications\AssetData;
use App\Data\Applications\ExpenseData;
use App\Data\Applications\IncomeData;
use App\Data\Applications\LiabilityData;
use App\Data\Applications\LoanData;
use App\Data\Applications\OccupancyData;
use App\Data\Applications\PersonData;
use App\Data\Applications\PurchaseData;
use App\Data\Applications\ReferenceData;
use App\Data\Applications\RoleData;
use App\Data\Applications\TotalExpensesData;
use App\Data\Applications\TotalIncomesData;
use App\Data\UserListData;
use App\Enums\Applications\ApplicationList;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\Applications\ListArchivedRequest;
use App\Http\Requests\Pages\Applications\ListDraftsRequest;
use App\Http\Requests\Pages\Applications\ListLostRequest;
use App\Http\Requests\Pages\Applications\ListSettledRequest;
use App\Http\Requests\Pages\Applications\ListSubmissionsRequest;
use App\Http\Requests\Pages\Applications\RolesPageRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Services\LenderFlowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class ApplicationController extends Controller
{
    use GeneratesTokens;

    public function show(Application $application, Request $request)
    {
        return redirect()->route('inertia.applications.loan-details', ['application' => $application, 'embed' => $request->get('embed')]);
    }

    public function edit(Request $request, Application $application)
    {
        return Inertia::render('Applications/ApplicationPage', [
            ...$this->generateStatelessTokenForIFrameEmbed(),
            'guid' => $application->guid,
        ]);
    }

    public function lenderFlow(Request $request, Application $application)
    {
        LenderFlowService::$routeName = 'lender-flow';

        $service = new LenderFlowService([
            'application' => $application->guid,
        ], false);

        $service->run();

        return Inertia::render('Applications/ApplicationPage', [
            ...$this->generateStatelessTokenForIFrameEmbed(),
            'guid' => $application->guid,
            'lender' => $service->responseData['flow'] ?? null,
        ]);
    }

    public function submissions(
        ListSubmissionsRequest $request,
        GetSubmissions $getSubmissions,
        GetTotalSubmissions $getTotalSubmissions,
        GetAccessibleUsers $getAccessibleUsers,
    ) {
        return Inertia::render('Applications/ListSubmissionsPage', [
            'reviewApplications' => fn () => $getSubmissions($request, ApplicationStatus::review(), $request->integer('review', 10)),
            'submittedApplications' => fn () => $getSubmissions($request, ApplicationStatus::submitted(), $request->integer('submitted', 10)),
            'approvedApplications' => fn () => $getSubmissions($request, ApplicationStatus::approved(), $request->integer('approved', 10)),
            'committedApplications' => fn () => $getSubmissions($request, ApplicationStatus::committed(), $request->integer('committed', 10)),
            'totalReviewApplications' => fn () => $getTotalSubmissions($request, ApplicationStatus::review()),
            'totalSubmittedApplications' => fn () => $getTotalSubmissions($request, ApplicationStatus::submitted()),
            'totalApprovedApplications' => fn () => $getTotalSubmissions($request, ApplicationStatus::approved()),
            'totalCommittedApplications' => fn () => $getTotalSubmissions($request, ApplicationStatus::committed()),
            'users' => fn () => $getAccessibleUsers->__invoke($request->authenticatedUser())->map(UserListData::fromUser(...)),
        ]);
    }

    public function drafts(
        ListDraftsRequest $request,
        ListApplications $listApplications,
        GetAccessibleUsers $getAccessibleUsers,
    ) {
        return Inertia::render('Applications/ListDraftsPage', [
            'applications' => fn () => $listApplications($request, ApplicationList::Drafts),
            'users' => fn () => $getAccessibleUsers->__invoke($request->authenticatedUser())->map(UserListData::fromUser(...)),
        ]);
    }

    public function settled(
        ListSettledRequest $request,
        ListApplications $listApplications,
        GetAccessibleUsers $getAccessibleUsers,
    ) {
        return Inertia::render('Applications/ListSettledPage', [
            'applications' => fn () => $listApplications($request, ApplicationList::Settled),
            'users' => fn () => $getAccessibleUsers->__invoke($request->authenticatedUser())->map(UserListData::fromUser(...)),
        ]);
    }

    public function lost(
        ListLostRequest $request,
        ListApplications $listApplications,
        GetAccessibleUsers $getAccessibleUsers,
    ) {
        return Inertia::render('Applications/ListLostPage', [
            'applications' => fn () => $listApplications($request, ApplicationList::Lost),
            'users' => fn () => $getAccessibleUsers->__invoke($request->authenticatedUser())->map(UserListData::fromUser(...)),
        ]);
    }

    public function archived(
        ListArchivedRequest $request,
        ListApplications $listApplications,
        GetAccessibleUsers $getAccessibleUsers,
    ) {
        return Inertia::render('Applications/ListArchivedPage', [
            'applications' => fn () => $listApplications($request, ApplicationList::Archived),
            'users' => fn () => $getAccessibleUsers->__invoke($request->authenticatedUser())->map(UserListData::fromUser(...)),
        ]);
    }

    public function people(Request $request, Application $application)
    {
        $application->load([
            'people.kind',
            'people.parentParts.kind',
            'people.incomes.kind',
            'people.occupancies.address',
        ]);

        $people = $application->people->filter(fn ($person) => ! $person->isOrphan())->values();

        return Inertia::render('Applications/PeoplePage', [
            'token' => $request->user()->createToken('react-wrapper')->accessToken,
            'people' => $people->map(
                fn ($person) => collect(PersonData::from($person))
                    ->put('incomes', IncomeData::collection($person->incomes))
                    ->put('occupancies', OccupancyData::collection($person->occupancies))
            ),
            'application' => collect(ApplicationData::from($application)->toArray())
                ->put('people', PersonData::collection($people)),
        ]);
    }

    public function roles(RolesPageRequest $request, GetSelectedRole $getSelectedRole, Application $application)
    {
        $application->load([
            'loan.kind',
            'expenses.kind',
            'expenses.people.kind',
            'people.kind',
            'people.incomes.kind',
            'people.occupancies',
            'people.expenses.kind',
            'people.assets.kind',
            'assets.kind',
            'assets.people',
            'assets.liabilities',
            'assets.expenses',
            'liabilities.people',
            'liabilities.expenses',
        ]);

        $expenses = $application->expenses()->whereNotOrphaned()->get();

        return Inertia::render('Applications/RolesPage', [
            'token' => $request->user()->createToken('react-wrapper')->accessToken,
            'application' => collect(ApplicationData::from($application)->toArray())
                ->put('loan', LoanData::from($application->loan))
                ->put('roles', RoleData::from($application->loan->childParts->first()))
                ->put('expenses', ExpenseData::collection($expenses))
                ->put('people', $application->people->filter(fn ($person) => ! $person->isOrphan())
                    ->values()
                    ->map(
                        fn ($person) => collect(PersonData::from($person))
                            ->put('occupancies', OccupancyData::collection($person->occupancies))
                            ->put('incomes', IncomeData::collection($person->incomes))
                    ))
                ->put('totalExpenses', TotalExpensesData::from($expenses)),
            'selected' => $getSelectedRole($request, $application),
        ]);
    }

    public function assets(Request $request, Application $application)
    {
        $application->load([
            'people.kind',
            'people.parentParts.kind',
            'people.assets.kind',
            'people.liabilities.kind',
            'people.liabilities.expenses',
            'people.expenses.kind',
            'assets.kind',
            'assets.people.kind',
            'assets.liabilities.kind',
            'assets.expenses.kind',
            'liabilities.kind',
            'liabilities.people.kind',
            'liabilities.expenses.kind',
            'expenses.kind',
            'expenses.people.kind',
        ]);

        $people = $application->people->filter(fn ($person) => ! $person->isOrphan())->values();
        $assets = $application->assets()->whereNotOrphaned()->get();
        $liabilities = $application->liabilities()->whereNotOrphaned()->get();
        $expenses = $application->expenses()->whereNotOrphaned()->get();

        return Inertia::render('Applications/AssetsPage', [
            'token' => $request->user()->createToken('react-wrapper')->accessToken,
            'people' => $people->map(
                fn ($person) => collect(PersonData::from($person))
                    ->put('assets', $person->assets->map(
                        fn ($asset) => collect(AssetData::from($asset))
                            ->put('people', PersonData::collection($asset->people))
                            ->put('liabilities', LiabilityData::collection($asset->liabilities))
                            ->put('expenses', ExpenseData::collection($asset->expenses))
                    ))
                    ->put('liabilities', $person->liabilities->map(
                        fn ($liability) => collect(LiabilityData::from($liability))
                            ->put('people', PersonData::collection($liability->people))
                            ->put('expenses', ExpenseData::collection($liability->expenses))
                    ))
                    ->put('expenses', $person->expenses->map(
                        fn ($expense) => collect(ExpenseData::from($expense))
                            ->put('people', PersonData::collection($expense->people))
                    ))
            ),
            'application' => collect(ApplicationData::from($application)->toArray())
                ->put('assets', $assets->map(
                    fn ($asset) => collect(AssetData::from($asset))
                        ->put('people', PersonData::collection($asset->people))
                        ->put('liabilities', LiabilityData::collection($asset->liabilities))
                        ->put('expenses', ExpenseData::collection($asset->expenses))
                ))
                ->put('liabilities', $liabilities->map(
                    fn ($liability) => collect(LiabilityData::from($liability))
                        ->put('people', PersonData::collection($liability->people))
                        ->put('expenses', ExpenseData::collection($liability->expenses))
                ))
                ->put('expenses', $expenses->map(
                    fn ($expense) => collect(ExpenseData::from($expense))
                        ->put('people', PersonData::collection($expense->people))
                ))
                ->put('people', PersonData::collection($people)),
        ]);
    }

    public function expenses(Request $request, Application $application)
    {
        $application->load([
            'expenses.kind',
            'people.kind',
        ]);

        $people = $application->people->filter(fn ($person) => ! $person->isOrphan())->values();
        $expenses = $application->expenses()->whereNotOrphaned()->get();

        return Inertia::render('Applications/ExpensesPage', [
            'token' => $request->user()->createToken('react-wrapper')->accessToken,
            'application' => collect(ApplicationData::from($application)->toArray())
                ->put('expenses', ExpenseData::collection($expenses))
                ->put('totalExpenses', TotalExpensesData::from($expenses))
                ->put('people', PersonData::collection($people)),
        ]);
    }

    public function purchases(Request $request, Application $application)
    {
        $application->load([
            'purchases.kind',
            'people.kind',
        ]);

        $people = $application->people->filter(fn ($person) => ! $person->isOrphan())->values();

        return Inertia::render('Applications/PurchasesPage', [
            'token' => $request->user()->createToken('react-wrapper')->accessToken,
            'purchases' => PurchaseData::collection($application->purchases),
            'application' => collect(ApplicationData::from($application)->toArray())
                ->put('people', PersonData::collection($people)),
        ]);
    }

    public function references(Request $request, Application $application)
    {
        $application->load([
            'references.address',
            'people.kind',
        ]);

        $people = $application->people->filter(fn ($person) => ! $person->isOrphan())->values();

        return Inertia::render('Applications/ReferencesPage', [
            'token' => $request->user()->createToken('react-wrapper')->accessToken,
            'application' => collect(ApplicationData::from($application)->toArray())
                ->put('references', ReferenceData::collection($application->references))
                ->put('people', PersonData::collection($people)),
        ]);
    }

    public function services(Request $request, Application $application)
    {
        $application->load([
            'people.kind',
            'people.parentParts.kind',
            'people.incomes.kind',
            'expenses.kind',
            'expenses.people',
        ]);

        $people = $application->people->filter(fn ($person) => ! $person->isOrphan())->values();
        $expenses = $application->expenses()->whereNotOrphaned()->get();

        return Inertia::render('Applications/ServicesPage', [
            'token' => $request->user()->createToken('react-wrapper')->accessToken,
            'application' => collect(ApplicationData::from($application)->toArray())
                ->put('expenses', ExpenseData::collection($expenses))
                ->put('totalExpenses', TotalExpensesData::from($expenses))
                ->put('loan', LoanData::from($application->loan))
                ->put('people', PersonData::collection($people)),
            'people' => $people->map(
                fn ($person) => collect(PersonData::from($person))
                    ->put('incomes', IncomeData::collection($person->incomes))
                    ->put('totalIncomes', TotalIncomesData::fromPerson($person))
            ),
        ]);
    }

    public function loanDetails(Request $request, Application $application)
    {
        $application->load([
            'loan.kind',
            'people.kind',
        ]);

        if ($application->lead && ($application->lead->expanded === 0 || is_null($application->lead->expanded))) {
            $application->lead->update(['should_expand' => 1]);
            $application->refresh();
            $application->lead->refresh();
        }

        $people = $application->people->filter(fn ($person) => ! $person->isOrphan())->values();

        return Inertia::render('Applications/LoanDetailsPage', [
            'token' => $request->user()->createToken('react-wrapper')->accessToken,
            'application' => collect(ApplicationData::from($application)->toArray())
                ->put('loan', LoanData::from($application->loan))
                ->put('people', PersonData::collection($people)),
        ]);
    }

    public function loanCalculator(Request $request, Application $application, Box $boxClient)
    {
        $this->authorize('view', $application);

        $application->load([
            'references.address',
            'people.kind',
        ]);

        $people = $application->people->filter(fn ($person) => ! $person->isOrphan())->values();

        return Inertia::render('Applications/LoanCalculatorPage', [
            'token' => $request->user()->createToken('react-wrapper')->accessToken,
            'application' => collect(ApplicationData::from($application)->toArray())
                ->put('people', PersonData::collection($people)),
        ]);
    }

    public function documents(Request $request, Application $application, Box $boxClient)
    {
        $this->authorize('view', $application);

        $application->load([
            'people.kind',
        ]);

        if (is_null($application->box)) {
            Log::info('Dispatching `CreateFoldersForApplication` job for `{application}` from `{class}`.', [
                'application' => $application->guid,
                'class' => self::class,
            ]);

            CreateFoldersForApplication::dispatch($application);
        }

        $folderId = (string) $application->box?->folder ?: '';
        $people = $application->people->filter(fn ($person) => ! $person->isOrphan())->values();

        $boxScopes = collect([
            BoxScope::BaseExplorer,
            BoxScope::ItemDownload,
            BoxScope::ItemUpload,
            BoxScope::ItemDelete,
            BoxScope::ItemRename,
        ])->toArray();

        return Inertia::render('Applications/DocumentsPage', [
            'token' => $request->user()->createToken('react-wrapper')->accessToken,
            'application' => collect(ApplicationData::from($application)->toArray())
                ->put('people', PersonData::collection($people)),
            'boxReady' => filled($folderId),
            'boxFolder' => $folderId,
            'boxToken' => $folderId ? $boxClient->scopedToken($folderId, $boxScopes) : '',
        ]);
    }

    public function taxInvoiceRequest(Request $request, Application $application)
    {
        return Inertia::render('Applications/TaxInvoiceRequestPage', [
            'token' => $request->user()->createToken('react-wrapper')->accessToken,
            'application' => collect(ApplicationData::from($application)),
        ]);
    }

    public function brokerageAndOriginationInvoice(Request $request, Application $application)
    {
        return Inertia::render('Applications/BrokerageAndOriginationInvoicePage', [
            'token' => $request->user()->createToken('react-wrapper')->accessToken,
            'application' => collect(ApplicationData::from($application)),
        ]);
    }
}
