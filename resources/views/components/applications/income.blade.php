<div class="avoid-break">
    <h4 class="mt-0 mb-0">{{ $title }}</h4>

    @if ($income->hasKind(
        \App\Nodifi\Enum\Kinds\Income::otherBenefits(),
    ))
        <dl class="row">
            <dd class="col-2">
                <div class="small text-muted">Start Date</div>
                <div>{{ $startDate }}</div>
            </dd>

            <dd class="col-2">
                @if ($isPrevious)
                    <div class="small text-muted">End Date</div>
                    <div>{{ $endDate }}</div>
                @endif
            </dd>

            <dd class="col-2"></dd>

            <dd class="col-2">
                <div class="small text-muted">Time</div>
                <div>{{ $duration }}</div>
            </dd>
        </dl>

        @if ($isCurrent)
            <dl class="row">
                <dd class="col-2">
                    <div class="small text-muted">Income Amount</div>
                    <div>{{ $amount }}</div>
                </dd>

                <dd class="col-2">
                    <div class="small text-muted">Income Period</div>
                    <div>{{ $period }}</div>
                </dd>

                <dd class="col-2"></dd>

                <dd class="col-2">
                    <div class="small text-muted">Net Monthly Amount</div>
                    <div>{{ $netMonthlyAmount }}</div>
                </dd>
            </dl>
        @endif

        <dl class="row">
            <dd class="col-10">
                <div class="small text-muted">Other Benefit Description</div>
                <div>{{ $income->other_benefit_description ?: '-' }}</div>
            </dd>
        </dl>

    @elseif ($income->hasKind(
        \App\Nodifi\Enum\Kinds\Income::companyDirector(),
    ))
        <dl class="row">
            <dd class="col-2">
                <div class="small text-muted">Start Date</div>
                <div>{{ $startDate }}</div>
            </dd>

            <dd class="col-2">
                @if ($isPrevious)
                    <div class="small text-muted">End Date</div>
                    <div>{{ $endDate }}</div>
                @endif
            </dd>

            <dd class="col-2"></dd>

            <dd class="col-2">
                <div class="small text-muted">Time</div>
                <div>{{ $duration }}</div>
            </dd>
        </dl>

        <dl class="row">
            <dd class="col-2">
                <div class="small text-muted">Business Name</div>
                <div>{{ $income->business_name ?: '-' }}</div>
            </dd>
        </dl>

    @elseif ($income->hasKind(
        \App\Nodifi\Enum\Kinds\Income::otherInvestment(),
        \App\Nodifi\Enum\Kinds\Income::incomeProtectionPayment(),
        \App\Nodifi\Enum\Kinds\Income::otherIncome(),
        \App\Nodifi\Enum\Kinds\Income::workersCompensation(),
    ))
        <dl class="row">
            <dd class="col-2">
                <div class="small text-muted">Start Date</div>
                <div>{{ $startDate }}</div>
            </dd>

            <dd class="col-2">
                @if ($isPrevious)
                    <div class="small text-muted">End Date</div>
                    <div>{{ $endDate }}</div>
                @endif
            </dd>

            <dd class="col-2"></dd>

            <dd class="col-2">
                <div class="small text-muted">Time</div>
                <div>{{ $duration }}</div>
            </dd>
        </dl>

        @if ($isCurrent)
            <dl class="row">
                <dd class="col-2">
                    <div class="small text-muted">Income Amount</div>
                    <div>{{ $amount }}</div>
                </dd>

                <dd class="col-2">
                    <div class="small text-muted">Income Period</div>
                    <div>{{ $period }}</div>
                </dd>

                <dd class="col-2"></dd>

                <dd class="col-2">
                    <div class="small text-muted">Net Monthly Amount</div>
                    <div>{{ $netMonthlyAmount }}</div>
                </dd>
            </dl>
        @endif

        <dl class="row">
            <dd class="col-10">
                <div class="small text-muted">Additional Comments</div>
                <div>{{ $income->additional_notes ?: '-' }}</div>
            </dd>
        </dl>

    @elseif ($income->hasKind(
        \App\Nodifi\Enum\Kinds\Income::rentalIncome(),
    ))
        <dl class="row">
            <dd class="col-2">
                <div class="small text-muted">Start Date</div>
                <div>{{ $startDate }}</div>
            </dd>

            <dd class="col-2">
                @if ($isPrevious)
                    <div class="small text-muted">End Date</div>
                    <div>{{ $endDate }}</div>
                @endif
            </dd>

            <dd class="col-2"></dd>

            <dd class="col-2">
                <div class="small text-muted">Time</div>
                <div>{{ $duration }}</div>
            </dd>
        </dl>

        <dl class="row">
            <dd class="col-12">
                <div class="small text-muted">Property Address</div>
                <div>{{ $address }}</div>
            </dd>
        </dl>

        @if ($isCurrent)
            <dl class="row">
                <dd class="col-2">
                    <div class="small text-muted">Income Amount</div>
                    <div>{{ $amount }}</div>
                </dd>

                <dd class="col-2">
                    <div class="small text-muted">Income Period</div>
                    <div>{{ $period }}</div>
                </dd>

                <dd class="col-2"></dd>

                <dd class="col-2">
                    <div class="small text-muted">Net Monthly Amount</div>
                    <div>{{ $netMonthlyAmount }}</div>
                </dd>
            </dl>
        @endif

    @elseif ($income->hasKind(
        \App\Nodifi\Enum\Kinds\Income::noIncome(),
    ))
        <dl class="row">
            <dd class="col-2">
                <div class="small text-muted">Start Date</div>
                <div>{{ $startDate }}</div>
            </dd>

            <dd class="col-2">
                @if ($isPrevious)
                    <div class="small text-muted">End Date</div>
                    <div>{{ $endDate }}</div>
                @endif
            </dd>

            <dd class="col-2"></dd>

            <dd class="col-2">
                <div class="small text-muted">Time</div>
                <div>{{ $duration }}</div>
            </dd>

            <dd class="col-2">
                <div class="small text-muted">No Income Reason</div>
                <div>{{ $income->no_income_reason ?: '-' }}</div>
            </dd>
        </dl>

        <dl class="row">
            <dd class="col-2">
                <div class="small text-muted">Additional Comments</div>
                <div>{{ $income->additional_notes ?: '-' }}</div>
            </dd>
        </dl>

    @elseif ($income->hasKind(
        \App\Nodifi\Enum\Kinds\Income::PAYGEmployment(),
    ))
        <dl class="row">
            <dd class="col-2">
                <div class="small text-muted">Start Date</div>
                <div>{{ $startDate }}</div>
            </dd>

            @if ($isPrevious)
                <dd class="col-2">
                    <div class="small text-muted">End Date</div>
                    <div>{{ $endDate }}</div>
                </dd>
            @else
                <dd class="col-2">
                    <div class="small text-muted">On Probation</div>
                    <div>{{ $income->employment_on_probation ?: '-' }}</div>
                </dd>
            @endif

            <dd class="col-2">
                <div class="small text-muted">Employment Status</div>
                <div>{{ $income->employment_job_status ?: '-' }}</div>
            </dd>

            <dd class="col-2">
                <div class="small text-muted">Time</div>
                <div>{{ $duration }}</div>
            </dd>

            <dd class="col-2">
                <div class="small text-muted">Job Title</div>
                <div>{{ $income->job_title ?? '-' }}</div>
            </dd>
        </dl>

        <dl class="row">
            <dd class="col-2">
                <div class="small text-muted">Employer Name</div>
                <div>{{ $income->employer_name ?: '-' }}</div>
            </dd>

            <dd class="col-2"></dd>

            <dd class="col-2">
                <div class="small text-muted">ABN</div>
                <div>{{ $income->abn?: '-' }}</div>
            </dd>

            <dd class="col-6">
                <div class="small text-muted">Address</div>
                <div>{{ $address ?: '-' }}</div>
            </dd>
        </dl>

        @if ($isCurrent)
            <p class="strong mb-0">Contact Person</p>

            <dl class="row">
                <dd class="col-2">
                    <div class="small text-muted">Name</div>
                    <div>{{ $income->employment_contact_person ?: '-' }}</div>
                </dd>

                <dd class="col-2">
                    <div class="small text-muted">Landline</div>
                    <div>{{ $contactPersonLandline }}</div>
                </dd>

                <dd class="col-2">
                    <div class="small text-muted">Direct Mobile</div>
                    <div>{{ $contactPersonDirectMobile }}</div>
                </dd>
            </dl>

            <p class="strong mb-0">Base Salary / Wage Details</p>

            <dl class="row">
                <dd class="col-2">
                    <div class="small text-muted">Net Standard Pay</div>
                    <div>{{ $amount }}</div>
                </dd>

                <dd class="col-2">
                    <div class="small text-muted">Income Period</div>
                    <div>{{ $period }}</div>
                </dd>

                <dd class="col-2">
                    <div class="small text-muted">Gross Annual Income</div>
                    <div>{{ $grossAnnualIncome }}</div>
                </dd>
            </dl>

            <p class="strong mb-0">Additional Package Elements</p>

            <dl class="row">
                <dd class="col-2">
                    <div class="small text-muted">Overtime Pay /mth net</div>
                    <div>{{ $overtimePay }}</div>
                </dd>

                <dd class="col-2">
                    <div class="small text-muted">Bonus /mth net</div>
                    <div>{{ $bonus }}</div>
                </dd>

                <dd class="col-2">
                    <div class="small text-muted">Commission /mth net</div>
                    <div>{{ $commission }}</div>
                </dd>

                <dd class="col-6">
                    <div class="small text-muted">Work Allowance /mth net</div>
                    <div>{{ $workAllowance}}</div>
                </dd>
            </dl>
        @endif

    @elseif ($income->hasKind(
        \App\Nodifi\Enum\Kinds\Income::selfEmployed(),
    ))
        <dl class="row">
            <dd class="col-2">
                <div class="small text-muted">Start Date</div>
                <div>{{ $startDate }}</div>
            </dd>

            @if ($isPrevious)
                <dd class="col-2">
                    <div class="small text-muted">End Date</div>
                    <div>{{ $endDate }}</div>
                </dd>
            @else
                <dd class="col-2"></dd>
            @endif

            <dd class="col-2">
                <div class="small text-muted">Employment Status</div>
                <div>{{ $income->employment_job_status ?: '-' }}</div>
            </dd>

            <dd class="col-2">
                <div class="small text-muted">Time</div>
                <div>{{ $duration }}</div>
            </dd>
        </dl>

        <dl class="row">
            <dd class="col-2">
                <div class="small text-muted">Business Name</div>
                <div>{{ $income->business_name ?: '-'}}</div>
            </dd>

            <dd class="col-2"></dd>

            <dd class="col-2">
                <div class="small text-muted">ABN</div>
                <div>{{ $income->abn ?: '-' }}</div>
            </dd>

            @if ($isCurrent)
                <dd class="col-6">
                    <div class="small text-muted">Address</div>
                    <div>{{ $address }}</div>
                </dd>
            @endif
        </dl>

        <dl class="row">
            <dd class="col-2">
                <div class="small text-muted">GST Registered</div>
                <div>{{ $gstRegistered ?: '-'}}</div>
            </dd>

            <dd class="col-2"></dd>

            <dd class="col-2">
                <div class="small text-muted">Nature of Business</div>
                <div>{{ $income->nature_of_business ?: '-' }}</div>
            </dd>
        </dl>

        @if ($isCurrent)
            <p class="strong mb-0">Base Salary / Wage Details</p>

            <dl class="row">
                <dd class="col-2">
                    <div class="small text-muted">Net Standard Pay</div>
                    <div>{{ $amount }}</div>
                </dd>

                <dd class="col-2">
                    <div class="small text-muted">Income Period</div>
                    <div>{{ $period }}</div>
                </dd>

                <dd class="col-2">
                    <div class="small text-muted">Gross Annual Income</div>
                    <div>{{ $grossAnnualIncome }}</div>
                </dd>

                <dd class="col-2">
                    <div class="small text-muted">Net Monthly Amount</div>
                    <div>{{ $netMonthlyAmount }}</div>
                </dd>
            </dl>
        @endif
    @else
        <dl class="row">
            <dd class="col-2">
                <div class="small text-muted">Start Date</div>
                <div>{{ $startDate }}</div>
            </dd>

            <dd class="col-2">
                @if ($isPrevious)
                    <div class="small text-muted">End Date</div>
                    <div>{{ $endDate }}</div>
                @endif
            </dd>

            <dd class="col-2"></dd>

            <dd class="col-2">
                <div class="small text-muted">Time</div>
                <div>{{ $duration }}</div>
            </dd>
        </dl>

        @if ($isCurrent)
            <dl class="row">
                <dd class="col-2">
                    <div class="small text-muted">Income Amount</div>
                    <div>{{ $amount }}</div>
                </dd>

                <dd class="col-2">
                    <div class="small text-muted">Income Period</div>
                    <div>{{ $period }}</div>
                </dd>

                <dd class="col-2"></dd>

                <dd class="col-2">
                    <div class="small text-muted">Net Monthly Amount</div>
                    <div>{{ $netMonthlyAmount }}</div>
                </dd>
            </dl>
        @endif
    @endif
</div>
