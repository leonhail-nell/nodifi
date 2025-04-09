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

        <h2 class="mt-4 mb-0">Loan Specific Details</h2>
    </div>
</div>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong">Product Type</div>
        <div>{{ $productType }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Lender</div>
        <div>{{ $lender }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong mb-0">Loan Reference</div>
        <div>{{ $loanReference }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong one-line">Finance For Business Purposes</div>
        <div>{{ $financeForBusinessPurposes }}</div>
    </div>

    @if(!$isSecured)
        <div class="col-3 mt-2">
            <div class="strong">Required Loan Amount</div>
            <div>{{ $requiredLoanAmount }}</div>
        </div>

        <div class="col-3 mt-2">
        <div class="strong">Total Amount Financed</div>
            <div>{{ $totalAmountFinanced }}</div>
        </div>
    @endif

    <div class="col-3 mt-2">
        <div class="strong">Loan Term</div>
        <div>{{ $loanTerm }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Balloon</div>
        <div>{{ $balloon }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Loan Rate</div>
        <div>{{ $loanRate }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Base Rate</div>
        <div>{{ $baseRate }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Brokerage Inc GST</div>
        <div>{{ $brokerageIncGst }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Brokerage Ex GST</div>
        <div>{{ $brokerageExGst }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Brokerage Net %</div>
        <div>{{ $brokerageNetPercentage }}</div>
    </div>
</div>

<div class="row">
    <div class="col-12 mt-4">
        <h2 class="mt-0 mb-0">Payment Details</h2>
    </div>
</div>

<div class="row">
    <div class="col-3 mt-2">
        <div class="strong">Payment Frequency</div>
        <div>{{ $paymentFrequency }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Payment Terms</div>
        <div>{{ $paymentTerms }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Monthly Account Keeping Fee (AKF)</div>
        <div>{{ $monthlyAccountKeepingFee }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Regular Monthly Payment (Inc AKF)</div>
        <div>{{ $regularMonthlyPayment }}</div>
    </div>
</div>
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
<!-- END application-for-business-summary -->
 