<?php

declare(strict_types=1);

namespace App\Equifax\Controllers;

use App\Equifax\Actions\CreateEquifaxReport;
use App\Equifax\Data\Requests\AddressFormInput;
use App\Equifax\Data\Requests\ApplyFormInput;
use App\Equifax\Data\Responses\ApplyEquifaxReportData;
use App\Equifax\Enums\FormRequest\PermissionType;
use App\Equifax\Enums\FormRequest\ReportMethod;
use App\Equifax\Enums\ReportType;
use App\Equifax\Requests\ApplicationApplyRequest;
use App\Http\Controllers\Controller;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\EquifaxReport;
use App\Models\Application\Person;
use App\Nodifi\Enum\Values\OccupancySituation;
use Illuminate\Validation\ValidationException;

final class SubmitApplicationApplyController extends Controller
{
    public function __invoke(
        ApplicationApplyRequest $request,
        Application $application,
        CreateEquifaxReport $createEquifaxReport,
    ) {
        ($user = $request->authenticatedUser())
            ->can('create', EquifaxReport::class);

        $reportMethod = $request->enum('reportMethod', ReportMethod::class);

        throw_if(
            is_null($currentAddress = $request->person()->current_address) && $reportMethod === ReportMethod::PersonalDetails,
            ValidationException::withMessages([
                'currentAddress' => 'Current address is required.',
            ])
        );

        return ApplyEquifaxReportData::fromEquifaxReport($createEquifaxReport->__invoke(
            owner: $user,
            reportType: $request->enum('permissionType', PermissionType::class)?->toReportType() ?: ReportType::Apply,
            request: ApplyFormInput::fromApplicationApplyRequestAndAddresses($application, $request, $currentAddress, $this->getPreviousAddress($request->person())),
            name: $this->name($reportMethod, $request->input('fullName') ?: $request->person()->fullName()),
            description: $this->description($reportMethod, $request->input('fileNumber'), $currentAddress?->fullAddress()),
            application: $application,
            for: $request->person(),
        ));
    }

    private function name(?ReportMethod $reportMethod, ?string $fullName): ?string
    {
        return match ($reportMethod) {
            ReportMethod::PersonalDetails => $fullName,
            default => null,
        };
    }

    private function description(?ReportMethod $reportMethod, ?string $fileNumber, ?string $currentAddress): string
    {
        return match ($reportMethod) {
            ReportMethod::FileNumber => 'File Number: '.$fileNumber,
            ReportMethod::PersonalDetails => $currentAddress ?: '-',
            default => '-',
        };
    }

    private function getPreviousAddress(Person $person): ?Address
    {
        /** @var \App\Models\Application\Address|null */
        $previousAddress = $person->occupancies
            ->where('occupancy_situation', OccupancySituation::previous()->value)
            ->sortByDesc->end_date
            ->first()
            ?->address;

        if (
            is_null($previousAddress)
            || AddressFormInput::fromAddress($previousAddress)->isValid() === false
        ) {
            return null;
        }

        return $previousAddress;
    }
}
