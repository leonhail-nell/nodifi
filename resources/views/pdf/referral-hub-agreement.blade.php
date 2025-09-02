<!DOCTYPE html>
<html lang=en>
<head>
    <title>{{ $title }}</title>

    <link href="{{ url('assets/css/pdf.css') }}" rel="stylesheet">
    <link href="{{ url('assets/fonts/inter/inter.css') }}" rel="stylesheet">
</head>
<body>
    <x-header title="Referral Agreement" :logo="$logoPath" />

    <br/><br/>

    <div class="referral-hub-terms">
        {{ $renderedTerms }}
    </div>

    <br/><br/>

    <h2>Fees</h2>

    <div class="container-fluid">
        <div class="row">
            @foreach($fees as $feesForLoanType)
                <div class="col-4">
                    <h3>{{ $feesForLoanType->loan_type->value }}</h3>

                    @if($feesForLoanType->fee_type === App\Enums\ReferralHubs\ReferralHubFeeType::FlatFee)
                        <small>Tiered fee based on Net Amount Financed</small>
                    @endif
                    <table>
                        <tbody>
                        @foreach($feesForLoanType->fees as $feeData)
                            @if($feesForLoanType->fee_type === App\Enums\ReferralHubs\ReferralHubFeeType::FlatFee)
                                <tr>
                                    <td><strong>{{ $feeData->minimumNaf->toDollars() }} - {{ $feeData->maximumNaf?->toDollars() ?? '∞' }}</strong></td>
                                    <td>{{ $feeData->feePaid->toDollars() }}</td>
                                </tr>
                            @else
                                <tr>
                                    <td>{{ "{$feeData->amount}% of upfront revenue ".($feeData->maximum ? "up to {$feeData->maximum->toDollars()}" : '') }}</td>
                                </tr>
                            @endif
                        @endforeach
                        @if($feesForLoanType->loan_type->getDefaultAdditionalFees()->isNotEmpty())
                            <tr>
                                <td><small>The following additional fees may also apply:</small></td>
                            </tr>
                            @foreach($feesForLoanType->loan_type->getDefaultAdditionalFees() as $additionalFee)
                                <tr>
                                    <td><small>&nbsp; - {{ $additionalFee->toLabel() }} ({{ $additionalFee->fee()->toDollars() }})</small></td>
                                </tr>
                            @endforeach
                        @endif
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>
    </div>

    <br/><br/>

    <h2>Executed as an agreement:</h2>

    <strong>By the Broker</strong>
    <br/>
    Accepted by {{ $referralHubExecutorName }} - {{ $referralHubName }}

    <br/><br/>

    <strong>By the Referrer</strong>
    <br/>
    Accepted by {{ $brokerGroupExecutorName }} - {{ $brokerGroupName }}
</body>
</html>
