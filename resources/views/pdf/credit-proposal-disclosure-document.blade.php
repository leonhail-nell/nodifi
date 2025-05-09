@extends('pdf.shared.layout')

@section('head')
    <style>
        .gray-box {
            background-color: #F0F0F0;
            padding: 16px;
        }
    </style>
@endsection
@section('content')
    <div class="page-with-header">
        <p class="text-sm" style="padding-bottom: 12px;">References to <span class="font-bold">the licensee, we, our, us</span> in this document mean <span class="font-bold">{{ $licenseeName }} ABN {{ $licenseeAbn }}, {{ $licenseeAddress }}, Ph. {{ $licenseePhone }}</span> and its related entities. References to <span class="font-bold">the broker</span> in this document mean the person or business who is providing credit assistance, either as a licensee, employee of the licensee, or as an authorised credit representative of the licensee.</p>

        <h2 style="margin-bottom: 8px;">Overview</h2>

        <p class="text-sm" style="margin-bottom: 8px;"><span class="font-bold">The Licensee</span> is a licensed provider of credit assistance under the National Consumer Credit Protection Act 2009. Australian Credit Licence Number {{ $licenseeAcl }}.</p>

        <p class="text-sm" style="padding-bottom: 12px;">This Credit Proposal Disclosure Document provides information on the commissions and fees that will be payable under the proposed finance the broker has provided credit assistance with.</p>

        <div class="gray-box" style="margin-bottom: 12px;">
            <h2 style="margin-bottom: 8px;">Credit representative business details</h2>

            <table>
                <tr>
                    <td style="width: 50%;">
                        <p class="text-sm" style="margin-bottom: 8px;">
                            <span class="font-bold">Business Name</span><br />
                            {{ $partnerName }}
                        </p>

                        <p class="text-sm" style="margin-bottom: 8px;">
                            <span class="font-bold">Credit Representative Number</span><br />
                            {{ $partnerCrn }}
                        </p>

                        <p class="text-sm" style="margin-bottom: 12px;">
                            <span class="font-bold">Address</span><br />
                            {{ $partnerAddressLine1 }}<br/>
                            {{ $partnerAddressLine2 }}
                        </p>
                    </td>

                    <td style="width: 50%;">
                        <p class="text-sm" style="margin-bottom: 8px;">
                            <span class="font-bold">ABN</span><br />
                            {{ $partnerAbn }}
                        </p>

                        <p class="text-sm" style="margin-bottom: 8px;">
                            <span class="font-bold">Phone Number</span><br />
                            {{ $partnerPhone }}
                        </p>
                    </td>
                </tr>
            </table>

            <h2 style="margin-bottom: 8px;">Credit representative person details</h2>

            <table>
                <tr>
                    <td style="width: 50%;">
                        <p class="text-sm" style="margin-bottom: 8px;">
                            <span class="font-bold">Name</span><br />
                            {{ $creditRepName }}
                        </p>

                        <p class="text-sm" style="margin-bottom: 8px;">
                            <span class="font-bold">Credit Representative Number</span><br />
                            {{ $creditRepCrn }}
                        </p>

                        <p class="text-sm" style="margin-bottom: 8px;">
                            <span class="font-bold">Email Address</span><br />
                            {{ $creditRepEmail }}
                        </p>
                    </td>

                    <td style="width: 50%;">
                        @if ($creditRepAbn)
                            <p class="text-sm" style="margin-bottom: 8px;">
                                <span class="font-bold">ABN</span><br />
                                {{ $creditRepAbn }}
                            </p>
                        @endif

                        <p class="text-sm" style="margin-bottom: 8px;">
                            <span class="font-bold">Phone Number</span><br />
                            {{ $creditRepPhone }}
                        </p>
                    </td>
                </tr>
            </table>
        </div>

        <h2 style="margin-bottom: 8px;">Applicant details</h2>

        <table style="margin-bottom: 12px;">
            <tr>
                @foreach ($applicants as $i => $applicant)
                    <td style="width: 50%;">
                        <p class="text-sm">
                            <span class="font-bold">Applicant {{ $i + 1 }}</span><br />
                            {{ $applicant['name'] }}<br/>
                            <span class="color-light-gray">{{ $applicant['email'] }}</span>
                        </p>
                    </td>
                @endforeach
            </tr>
        </table>

        <h2 style="margin-bottom: 8px;">Details of proposed credit</h2>

        <table style="width: 50%; margin-bottom: 12px;">
            <tr>
                <td class="font-bold"><p class="text-sm font-bold">Financier</p></td>
                <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ $financier }}</p></td>
            </tr>

            <tr>
                <td class="font-bold"><p class="text-sm font-bold">Financed Amount</p></td>
                <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ $financedAmount }}</p></td>
            </tr>

            <tr>
                <td class="font-bold"><p class="text-sm font-bold">Finance Term</p></td>
                <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ $financeTerm }}</p></td>
            </tr>

            <tr>
                <td class="font-bold"><p class="text-sm font-bold">Balloon</p></td>
                <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ $balloon }}</p></td>
            </tr>

            @if(isset($regularRepayment))
                <tr>
                    <td class="font-bold"><p class="text-sm"><span class="font-bold">Regular Repayment</span><br /><span class="text-light-gray text-xs">Excluding any account keeping fees</span></p></td>
                    <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ $regularRepayment }}</p></td>
                </tr>
            @endif

            @if(isset($monthlyAccountKeepingFee))
                <tr>
                    <td class="font-bold"><p class="text-sm font-bold">Monthly Account Keeping Fee</p></td>
                    <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ $monthlyAccountKeepingFee }}</p></td>
                </tr>
            @endif

            <tr>
                <td class="font-bold"><p class="text-sm"><span class="font-bold">Monthly Repayment</span><br /><span class="text-light-gray text-xs">Including any account keeping fees</span></p></td>
                <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ \App\Nodifi\Money\Money::make($monthlyRepayment)->toDollars() }}</p></td>
            </tr>
        </table>

        <p class="text-xs text-light-gray">The above details are correct at the time the broker has lodged your application with the lender. The final terms, conditions, and fees may differ from the information in this document. Before you accept your loan offer, you should check the offer carefully to ensure that the terms of the loan meet your requirements. If the lender or product change the broker will issue a new Credit Proposal Disclosure Document.</p>
    </div>

    <div class="page-with-header">
        <h2 style="margin-bottom: 8px;">Estimated fees payable by you to the broker</h2>

        <p class="text-sm" style="margin-bottom: 12px;">As disclosed in the Credit Guide and Quote document signed by you, the broker may charge a fee for providing credit assistance. This fee is commonly referred to as an Origination Fee. This fee is only payable once per loan the broker provides assistance with. It is not payable if your application for finance is declined, or if you choose not to accept an approval. This fee is usually included in the financed amount of your loan and payable over the life of the loan. If financed, the fee will be disclosed in the disbursements section of the loan contract. The fee payable based on the lender and product selected is {{ $originationFee }}</p>

        <h2 style="margin-bottom: 8px;">Estimated fees payable by you to the financier</h2>

        <table style="margin-bottom: 12px;">
            <tr>
                <td style="width: 50%">
                    <table>
                        <tr>
                            <td><p class="text-sm font-bold">Establishment Fee</p></td>
                            <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ $establishmentFee }}</p></td>
                        </tr>

                        <tr>
                            <td><p class="text-sm font-bold">Risk Fee</p></td>
                            <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ $riskFee }}</p></td>
                        </tr>

                        <tr>
                            <td><p class="text-sm font-bold">PPSR Fee</p></td>
                            <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ $ppsrFee }}</p></td>
                        </tr>

                        <tr>
                            <td><p class="text-sm font-bold">Other Bank Fees</p></td>
                            <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ $otherBankFees }}</p></td>
                        </tr>

                        <tr>
                            <td><p class="text-sm font-bold">Total Bank Fees</p></td>
                            <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ $totalBankFees }}</p></td>
                        </tr>

                        <tr>
                            <td><p class="text-sm font-bold">Credit Available After All Bank Fees</p></td>
                            <td><p class="text-sm text-right">{{ $creditAvailable }}</p></td>
                        </tr>
                    </table>
                </td>

                <td style="width: 50%">
                    <p class="text-sm color-light-gray" style="margin-left: 32px;">The broker is required to disclose these fees to you. These figures are estimates based on the lender and product selected. There may be other fees payable to the financier and/or other parties. Some or all of these fees may be financed into the loan or you may elect to pay some or all of these fees upfront. The exact fees and charges applicable to your loan will be disclosed on the loan contract for you to consider before accepting.</p>
                </td>
            </tr>
        </table>

        <h2 style="margin-bottom: 8px;">Commission</h2>

        <p class="text-sm" style="margin-bottom: 8px;">The licensee and/or the broker and/or its employees, or Directors, or its related entities may receive commissions from a credit provider where the broker has provided credit assistance to the applicant. These commissions are not fees payable by you. Based on the information the broker currently has, the broker reasonably estimates the commission to be between 0.00% and 15.00% of the total loan amount. For example, where the assistance provided is for a $10,000 loan, the commission payable may be between $0.00 and $1,500.00.</p>

        <p class="text-sm" style="margin-bottom: 8px;">This commission may at times be passed on in full, or in part, to either a referral partner of the broker or related entities of the broker or licensee. <span class="font-bold">Please note. In the event the broker has passed on all commissions and fees generated from a loan to the broker’s aggregator or partner, the referral fees section will state the referral fee as being 100% of all commission. That includes the origination fee if an origination fee was charged.</span></p>

        <p class="text-sm" style="margin-bottom: 8px;">In certain cases, some lenders may also provide additional incentives to the licensee and/or the broker. These incentives may be in the form of volume bonuses, conferences, training and marketing allowances, or other forms of incentives. The possible incentives are not ascertainable at this time.</p>

        <p class="text-sm" style="margin-bottom: 12px;">For more information relating to how the commission is calculated, including a reasonable estimate of commission payable, please ask the broker.</p>

        <h2 style="margin-bottom: 8px;">Referral fees</h2>

        <p class="text-sm" style="margin-bottom: 8px;">Where your business has been referred to the broker by a referral partner of the broker, the broker is obliged to inform you of that relationship and disclose a reasonable estimate of the fee or commission the broker will pay them for referring your business to the broker. Please note, any referral fee or commission is not payable by you.</p>

        <p class="text-sm" style="margin-bottom: 8px;">If your business was referred to the broker, the details of that partner who is entitled to the referral fee, and an estimate of the fee, will be noted here:</p>

        <table style="width: 50%; margin-bottom: 8px;">
            <tr>
                <td><p class="text-sm font-bold">Referral Partner</p></td>
                <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ $referralPartner }}</p></td>
            </tr>

            <tr>
                <td><p class="text-sm font-bold">Fee Estimate</p></td>
                <td><p class="text-sm text-right" style="margin-bottom: 4px;">{{ $feeEstimate }}</p></td>
            </tr>
        </table>

        <p class="text-sm color-light-gray" style="margin-bottom: 8px;">Where the estimate is a percentage, that percentage will be in relation to all commission and fees the broker has or will receive in return for the assistance provided. For example, if the fee estimate is 100% and the total commission and fees the broker received was $1,500, then the referral fee would equate to $1,500.</p>

        <p class="text-sm" style="margin-bottom: 12px;">In some occasions, the master agreement may be with the aggregator or dealer group which the referring partner belongs to. If that is the case, the referral fee will be paid to the aggregator or dealer group first for them to pass on.</p>

        <h2 style="margin-bottom: 8px;">Important</h2>

        <p class="text-sm">This document is not an offer from a financier, nor is it confirmation of a finance approval.<br /><span class="font-bold">If you have any questions regarding the information contained in this document, please contact us promptly.</span></p>
    </div>

    <div class="page-with-header no-page-break-after">
        <h2 style="margin-bottom: 8px;">Explanation of lender fees</h2>

        <h3 style="margin-bottom: 8px;">What is a risk fee?</h3>

        <p class="text-sm" style="margin-bottom: 12px;">A risk fee is a fee some lenders may charge when they decide to approve an application for a customer who has an application profile that fits into a riskier bucket. This can be caused due to many factors, including credit history, banking conduct, and previous loan repayment history.</p>

        <h3 style="margin-bottom: 8px;">What is an establishment fee?</h3>

        <p class="text-sm" style="margin-bottom: 12px;">An establishment fee is a fee some lenders may charge to cover the costs associated with setting up your new loan. Another name for this fee is an application fee.</p>

        <h3 style="margin-bottom: 8px;">What is a PPSR fee?</h3>

        <p class="text-sm" style="margin-bottom: 12px;">A PPSR fee is a fee some lenders may charge on secured loans where the asset being used as security is registered with the Personal Property Security Register. Information about the PPSR can be found at www.ppsr.gov.au</p>

        <h2 style="margin-bottom: 8px;">Other common lender fees associated with a loan</h2>

        <h3 style="margin-bottom: 8px;">What is a break fee?</h3>

        <p class="text-sm" style="margin-bottom: 12px;">A break fee is a lender charge that may occur when a fixed-rate loan is paid out early, or where additional payments have been made onto the loan outside of the contract amounts. In some circumstances, they may be quite high. Generally speaking, a break fee is payable when the financier's cost of funds has come down since the inception of the loan. Break fees are different from early termination fees and discharge fees.</p>

        <h3 style="margin-bottom: 8px;">How are break fees calculated?</h3>

        <p class="text-sm" style="margin-bottom: 8px;">The reason there is a cost associated with breaking your fixed rate is that the lender will make a financial loss. Lenders calculate break costs is by calculating the difference between the wholesale interest rate at the establishment of the loan and at the time of breaking, along with accounting for how much time remains on the fixed term. If the wholesale interest rate has not decreased, you may avoid paying break costs.</p>

        <p class="text-sm" style="margin-bottom: 8px;">Break costs are calculated on these primary factors:</p>

        <ul class="list" style="margin-bottom: 12px;">
            <li><p class="text-sm">How much time was left remaining in the fixed term.</p></li>
            <li><p class="text-sm">The difference in the lender's cost of funds at the time of breaking in comparison to when the loan initially settled.</p></li>
        </ul>

        <h3 style="margin-bottom: 8px;">What is an early termination fee?</h3>

        <p class="text-sm" style="margin-bottom: 12px;">Some lenders will make you pay a penalty or early termination fee if you pay off your loan ahead of schedule. This would be in addition to any applicable Break Fee. This is to compensate them for the interest payments they don't get to collect. Details of the early termination fee will be disclosed on your loan contract in most circumstances. The amount is usually a combination of a small set amount plus an amount that is prorated over the life of the loan.</p>

        <h3 style="margin-bottom: 8px;">What is a monthly account keeping fee?</h3>

        <p class="text-sm">A monthly account keeping fee is a fee some lenders may charge each month the loan is active to cover the ongoing administrative costs associated with your loan.</p>
    </div>
@endsection
