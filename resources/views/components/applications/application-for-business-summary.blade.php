<!-- START application-for-business-summary -->
<div class="row">
    <div class="col-12">
        <div class="section-header mb-0">
            <p>Summary</p>
            <h1>Application Summary</h1>
        </div>

        <div class="mt-4 strong">Applicant</div>
        <div class="">
            <span>{{ $applicantName }}</span>

            @if ($applicantAbn)
                <span>ABN: {{ $applicantAbn }}</span>
            @endif

            @if ($applicantAcn)
                <span>ACN: {{ $applicantAcn }}</span>
            @endif
        </div>

        @if($displayKeyPeople)
          <h2 class="mt-4">Key People</h2>

          <table class="table mb-0 mt-2">
            <thead>
                <tr>
                    <th>Role</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Address</th>
                </tr>
            </thead>
            <tbody>
                @foreach($keyPeople as $keyPerson)
                    <tr>
                        <td>{{ $keyPerson->role }}</td>
                        <td>{{ $keyPerson->name }}</td>
                        <td>{{ $keyPerson->phone }}</td>
                        <td>{{ $keyPerson->email }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @endif
        
        @if($displayBusinessGuarantors)
            <h2 class="mt-4">Guarantors</h2>
            @foreach($businessGuarantors as $business)
                <div class="ml-2 mt-1">{{$business->name}}</div>
            @endforeach
        @endif

        <h2 class="mt-4 mb-0">Loan Specific Details</h2>
    </div>
</div>

<div class="row">
    @foreach($loanSpecificDetails as $detail)
        <div class="col-3 mt-2">
            <div class="strong">{{ $detail->label }}</div>
            <div>{{ $detail->value }}</div>
        </div>
    @endforeach
</div>

<div class="row">
    <div class="col-12 mt-4">
        <h2 class="mt-0 mb-0">Payment Details</h2>
    </div>
</div>

<div class="row">
    @foreach($paymentDetails as $detail)
        <div class="col-3 mt-2">
            <div class="strong">{{ $detail->label }}</div>
            <div>{{ $detail->value }} @if($detail->muted)<span class="text-muted">{{ $detail->muted }}</span>@endif</div>
        </div>
    @endforeach
</div>

@if($structuredPayments->isNotEmpty())
    <div class="row">
        <div class="col-12 mt-4">
            <h2 class="mt-0 mb-0">Structured Payments</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-12 mt-2">
            <table class="table mb-0">
                <thead>
                <tr>
                    <th style="width: 10%">Repayment</th>
                    <th style="width: 50%">Date</th>
                    <th style="width: 20%" class="text-right">Payment Amount</th>
                    <th style="width: 20%">Plus Regular Repayment</th>
                </tr>
                </thead>
                <tbody>
                @foreach($structuredPayments as $scheduledPayment)
                    <tr>
                        <td>{{ $scheduledPayment->repayment }}</td>
                        <td>{{ $scheduledPayment->date }}</td>
                        <td class="text-right">{{ $scheduledPayment->paymentAmount }}</td>
                        <td>{{ $scheduledPayment->plusRegularRepayment }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="row">
    <div class="col-12 mt-4">
        <h2 class="mt-0 mb-0">Funding Position</h2>
    </div>
</div>

<div class="row">
    @if ($isSecured)
    <div class="col-4 mt-2">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Requirements</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Sale Type</td>
                    <td class="text-right">{{ $saleType }}</td>
                </tr>
                <tr>
                    <td>Purchase Price</td>
                    <td class="text-right">{{ $purchasePrice }}</td>
                </tr>
                <tr>
                    <td>Deposit</td>
                    <td class="text-right">{{ $deposit }}</td>
                </tr>
                <tr>
                    <td>Trade in Amount</td>
                    <td class="text-right">{{ $tradeInAmount }}</td>
                </tr>
                <tr>
                    <td>Payout Amount</td>
                    <td class="text-right">{{ $payoutAmount }}</td>
                </tr>
                @if ($showPolicyFields)
                    <tr>
                        <td>Financed Policies</td>
                        <td class="text-right">{{ $financedPolicies }}</td>
                    </tr>
                @endif
                <tr class="strong">
                    <td>Required Loan Amount</td>
                    <td class="text-right">{{ $requiredLoanAmount }}</td>
                </tr>
                @if ($showPolicyFields)
                    <tr>
                        <td>Upfront Policies</td>
                        <td class="text-right">{{ $upfrontPolicies }}</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div class="col-8 mt-2">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th colspan="6">Fees and Insurance</th>
                </tr>
            </thead>
            <tbody>
                <tr class="strong">
                    <td>Bank Fees</td>
                    <td></td>
                    <td class="text-right">Financed</td>
                    <td>Other Fees</td>
                    <td></td>
                    <td class="text-right">Financed</td>
                </tr>

                <tr>
                    <td>Establishment Fee</td>
                    <td class="text-right">{{ $establishmentFee }}</td>
                    <td class="text-right">{{ $establishmentFeeFinanced }}</td>

                    @if ($supportsOriginationFee)
                        <td>Origination Fee</td>
                        <td class="text-right">{{ $originationFee }}</td>
                        <td class="text-right">{{ $originationFeeFinanced }}</td>
                    @endif
                </tr>

                @if ($supportsRiskFee)
                    <tr>
                        <td>Risk Fee</td>
                        <td class="text-right">{{ $riskFee }}</td>
                        <td class="text-right">{{ $riskFeeFinanced }}</td>
                        <td>Lender Rebate</td>
                        <td class="text-right">{{ $lenderRebate }}</td>
                        <td></td>
                    </tr>
                @endif

                @if ($supportsPpsrFee)
                    <tr>
                        <td>PPSR Fee</td>
                        <td class="text-right">{{ $ppsrFee }}</td>
                        <td class="text-right">{{ $ppsrFeeFinanced }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                @endif

                <tr>
                    <td>Other Bank Fees</td>
                    <td class="text-right">{{ $otherBankFees }}</td>
                    <td class="text-right">{{ $otherBankFeesFinanced }}</td>
                    <td class="strong">Total Financed Fees</td>
                    <td></td>
                    <td class="text-right strong">{{ $totalFinancedFees }}</td>
                </tr>

                <tr class="strong">
                    <td>Total Bank Fees</td>
                    <td class="text-right">{{ $totalBankFees}}</td>
                    <td></td>
                    <td>Total Upfront Fees</td>
                    <td></td>
                    <td class="text-right">{{ $totalUpfrontFees }}</td>
                </tr>
            </tbody>
        </table>
    </div>
    @else
        <div class="col-12 mt-2">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th colspan="6">Fees and Insurance</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="strong">
                        <td>Bank Fees</td>
                        <td></td>
                        <td class="text-right">Financed</td>
                        <td>Other Fees</td>
                        <td></td>
                        <td class="text-right">Financed</td>
                    </tr>

                    <tr>
                        <td>Establishment Fee</td>
                        <td class="text-right">{{ $establishmentFee }}</td>
                        <td class="text-right">{{ $establishmentFeeFinanced }}</td>
                        <td>Origination Fee</td>
                        <td class="text-right">{{ $originationFee }}</td>
                        <td class="text-right">{{ $originationFeeFinanced }}</td>
                    </tr>

                    <tr>
                        <td>Risk Fee</td>
                        <td class="text-right">{{ $riskFee }}</td>
                        <td class="text-right">{{ $riskFeeFinanced }}</td>
                        <td>Lender Rebate</td>
                        <td class="text-right">{{ $lenderRebate }}</td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>PPSR Fee</td>
                        <td class="text-right">{{ $ppsrFee }}</td>
                        <td class="text-right">{{ $ppsrFeeFinanced }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>

                    <tr>
                        <td>Other Bank Fees</td>
                        <td class="text-right">{{ $otherBankFees }}</td>
                        <td class="text-right">{{ $otherBankFeesFinanced }}</td>
                        <td class="strong">Total Financed Fees</td>
                        <td></td>
                        <td class="text-right strong">{{ $totalFinancedFees }}</td>
                    </tr>

                    <tr class="strong">
                        <td>Total Bank Fees</td>
                        <td class="text-right">{{ $totalBankFees}}</td>
                        <td></td>
                        <td>Total Upfront Fees</td>
                        <td></td>
                        <td class="text-right">{{ $totalUpfrontFees }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    @endif
</div>

@if($hasRepaymentSummary)
    <div class="row">
        <div class="col-12 mt-4">
            <h2 class="mt-0 mb-0">Repayment Summary</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-6 mt-2">
            <div class="col-8">
                <p class="text-left text-muted">Total Balance Payable</p>
            </div>
            <div class="col-4">
                <p class="text-right strong">{{ $totalBalancePayable }}</p>
            </div>

            <div class="col-6">
                <p class="text-left text-muted">- Claimable GST</p>
            </div>
            <div class="col-6">
                <p class="text-right strong">{{ $claimableGst }}</p>
            </div>

            <hr>

            <div class="col-8">
                <p class="text-left text-muted">Total Amount Financed (Ex Brokerage)</p>
            </div>
            <div class="col-4">
                <p class="text-right strong">{{ $totalAmountFinancedExBrokerage }}</p>
            </div>

            <div class="col-8">
                <p class="text-left text-muted">+ Net Brokerage</p>
            </div>
            <div class="col-4">
                <p class="text-right strong">{{ $netBrokerage }}</p>
            </div>

            <div class="col-12">
                <hr>
            </div>

            <div class="col-8">
                <p class="text-left text-muted">Total Amount Financed (Inc Brokerage)</p>
            </div>
            <div class="col-4">
                <p class="text-right strong">{{ $totalAmountFinancedIncBrokerage }}</p>
            </div>

            <div class="col-8">
                <p class="text-left text-muted">Base Interest Rate %</p>
            </div>
            <div class="col-4">
                <p class="text-right strong">{{ $baseInterestRate }}</p>
            </div>

            <div class="col-8">
                <p class="text-left text-muted">Effective Rate %</p>
            </div>
            <div class="col-4">
                <p class="text-right strong">{{ $effectiveRate }}</p>
            </div>

            <div class="col-8">
                <p class="text-left text-muted">Repayment (Ex GST)</p>
            </div>
            <div class="col-4">
                <p class="text-right strong">{{ $repaymentExGst }}</p>
            </div>

            <div class="col-8">
                <p class="text-left text-muted">Repayment GST Amount</p>
            </div>
            <div class="col-4">
                <p class="text-right strong">{{ $repaymentGstAmount }}</p>
            </div>

            <div class="col-8">
                <p class="text-left text-muted">Repayment Total (Inc GST)</p>
            </div>
            <div class="col-4">
                <p class="text-right strong">{{ $repaymentTotalIncGst }}</p>
            </div>
        </div>

        <div class="col-6 mt-2">
            <div class="col-8">
                <p class="text-left text-muted">Luxury Car Tax</p>
            </div>
            <div class="col-4">
                <p class="text-right strong">{{ $luxuryCarTax }}</p>
            </div>

            <div class="col-8">
                <p class="text-left text-muted">Non-Claimable GST</p>
            </div>
            <div class="col-4">
                <p class="text-right strong">{{ $nonClaimableGst }}</p>
            </div>

            <div class="col-8">
                <p class="text-left text-muted">GST Amount</p>
            </div>
            <div class="col-4">
                <p class="text-right strong">{{ $gstAmount }}</p>
            </div>
        </div>
    </div>
@endif

<!-- END application-for-business-summary -->
 