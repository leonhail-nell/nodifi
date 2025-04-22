<!-- START application-for-individual-summary -->
<div class="row">
    <div class="col-12">
        <div class="section-header mb-0">
            <p>Summary</p>
            <h1>Application Details</h1>
        </div>

        <h2 class="mt-4 mb-0">Key People</h2>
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

    <div class="col-3 mt-2">
        <div class="strong">Total Amount Financed</div>
        <div>{{ $totalAmountFinanced }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Loan Term</div>
        <div>{{ $loanTerm }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Customer Rate</div>
        <div>{{ $customerRate }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Base Rate</div>
        <div>{{ $baseRate }}</div>
    </div>

    @if($supportsBalloon)
        <div class="col-3 mt-2">
            <div class="strong">Net Balloon</div>
            <div>{{ $netBalloon }}</div>
        </div>
    @endif

    <div class="col-3 mt-2">
        <div class="strong">Brokerage (Ex GST)</div>
        <div>{{ $brokerageExGst }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Brokerage (Inc GST)</div>
        <div>{{ $brokerageIncGst }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Estimated Settlement</div>
        <div>{{ $estimatedSettlement }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Estimated Maturity</div>
        <div>{{ $estimatedMaturity }}</div>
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
        <div class="strong">Regular Repayment (ex AKF)</div>
        <div>{{ $regularRepaymentExAkf }} <span class="text-muted">/{{ $paymentFrequency }}</span></div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Monthly Account Keeping Fee (AKF)</div>
        <div>{{ $monthlyAccountKeepingFee }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Regular Monthly Payment (Inc AKF)</div>
        <div>{{ $regularMonthlyPayment }}</div>
    </div>

    <div class="col-3 mt-2">
        <div class="strong">Total Repayments</div>
        <div>{{ $totalRepayments }}</div>
    </div>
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
<!-- END application-for-individual-summary -->
 