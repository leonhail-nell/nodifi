@extends('pdf.shared.layout')

@php
// Required as blade templates don't handle the "." character in template
// parameters too well.
$data = get_defined_vars()['__data'];
@endphp

@section('content')
    <div class="page">
        <p style="height: 0px;">&nbsp;</p>
        <h2 style="padding-bottom: 8px;">A message from your broker</h2>
        <p style="padding-bottom: 16px">Hi {{ $data['customer.name'] }},</p>

        <p style="padding-bottom: 16px">
            Thank you for this opportunity to help you achieve your goals – I’m excited to go on this journey with
            you!
        </p>

        <p style="padding-bottom: 16px">
            <span class="font-bold">What you can expect from me.</span> I’m your personal negotiator with over 20 lenders. My focus is on finding
            and presenting you with an option that meets your current needs, keeping the process simple, and
            importantly, helping you reach your financial goals.
        </p>

        <p style="padding-bottom: 16px">
            <span class="font-bold">Your personalised Credit Proposal</span> features a competitive option for your new loan (based on your
            current financial situation). It outlines:
        </p>

        <ul style="padding-left: 16px; padding-bottom: 16px;" class="text-md color-gray">
            <li style="padding-bottom: 4px;">What we have discussed; the information provided by you on your requirements, objectives and goals.</li>
            <li style="padding-bottom: 4px;">What I recommend; and why I believe this recommendation meets your requirements and objectives.</li>
            <li style="padding-bottom: 4px;">What it will cost you; we are transparent so any fees, commissions, interest or charges relating to the products and services are laid out for you to see.</li>
        </ul>

        <p style="padding-bottom: 16px">
            <span class="font-bold">What’s next?</span> Please check all your information in this Credit Proposal Disclosure is correct. Take some
            time to review the option presented and understand what it means to proceed.
        </p>

        <p style="padding-bottom: 16px">
            Once you are ready, I will make it happen.
        </p>

        <p style="padding-bottom: 16px">
            I’m just a phone call or email away for any questions you may have.
        </p>

        <p style="padding-bottom: 16px">
            {{ $data['broker.name'] }}.
        </p>

        <h4 style="padding-bottom: 8px;">Important:</h4>
        <p style="padding-bottom: 16px;">
            This document is not an offer from a financier, nor is it confirmation of a finance approval.
            If you have any questions regarding the information contained in this document, please contact
            us promptly.<br />
            Unless specified in a separate contract, we do not provide legal and/or financial advice. Accordingly,
            it is important to ensure that you understand your legal obligation under the proposed loan, and the
            financial consequences. If you have any doubts you should obtain independent legal and financial advice.
            We do not determine or recommend the conditions of the credit contract (such as interest rates, fees,
            or the term of the loan).
        </p>
    </div>

    <div class="page">
        <h2 style="padding-bottom: 8px;">Broker Details:</h2>
        <table style="margin-bottom: 16px;" class="width-full text-md color-gray">
            <tr>
                <td style="padding-bottom: 2px;">{{ $data['broker.name'] }}</td>
                <td style="padding-bottom: 2px;">{{ $data['acl.entityName'] }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px;">{{ $data['broker.entityName'] }}</td>
                <td style="padding-bottom: 2px;">{{ $data['acl.address'] }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px;">{{ $data['broker.address'] }}</td>
                <td style="padding-bottom: 2px;">{{ $data['acl.email'] }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px;">Credit Rep Number {{ $data['broker.number'] }}</td>
                <td style="padding-bottom: 2px;">{{ $data['acl.number'] }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px;">ABN {{ $data['broker.abn'] }}</td>
                <td style="padding-bottom: 2px;">{{ $data['acl.abn'] }}</td>
            </tr>
        </table>

        <p style="padding-bottom: 16px">
            Let's review your preferences.
        </p>

        <p style="padding-bottom: 16px">
            Your preferences have driven our recommendation. These factors have helped me narrow down the available
            options. I understand why these are important to you and have considered any special requirements in my
            recommendations. If you have any questions about this don’t hesitate to ask.
        </p>

        <h4 style="padding-bottom: 8px;">What are you Looking to do?</h4>
        <p style="padding-bottom: 16px">
            {{ $data['cpdd.looking_for'] }}
        </p>

        <h4 style="padding-bottom: 8px;">Immetiate Goals and Objectives</h4>
        <p style="padding-bottom: 16px">
            {{ $data['cpdd.needs_objectives'] }}
        </p>

        <h4 style="padding-bottom: 8px;">Lender Preference</h4>
        <table style="margin-bottom: 16px;" class="width-full text-md color-gray">
            <tr>
                <td style="padding-bottom: 2px;">Lender:</td>
                <td style="padding-bottom: 2px;">{{ $data['loan.lender'] }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px;">Why this lender:</td>
                <td style="padding-bottom: 2px;">{{ $data['cpdd.why_this_lender'] }}</td>
            </tr>
        </table>

        <table style="margin-bottom: 16px;" class="width-full text-md color-gray">
            <tr>
                <td class="font-bold" style="padding-bottom: 8px;">Repayment Preferences</td>
                <td class="font-bold" style="padding-bottom: 8px;">Other Requirements</td>
            </tr>
            <tr>
                <td class="font-bold" style="padding-bottom: 2px;">Budgeted Payment Amount</td>
                <td class="font-bold" style="padding-bottom: 2px;">When do you need the funds / vehicle?</td>
            </tr>
            <tr>
                <td style="padding-bottom: 8px;">{{ $data['cpdd.client_budgeted_monthly_repayment'] }}</td>
                <td style="padding-bottom: 8px;">{{ $data['cpdd.client_settlement'] }}</td>
            </tr>
            <tr>
                <td class="font-bold" style="padding-bottom: 2px;">Repayment Frequency</td>
                <td class="font-bold" style="padding-bottom: 2px;">Private Sale or Dealership Purchase?</td>
            </tr>
            <tr>
                <td style="padding-bottom: 8px;">{{ $data['loan.requested_payment_frequency'] }}</td>
                <td style="padding-bottom: 8px;">{{ $data['loan.sale_type'] }}</td>
            </tr>
            <tr>
                <td class="font-bold" style="padding-bottom: 2px;" colspan="2">Preferred Loan Term</td>
            </tr>
            <tr>
                <td style="padding-bottom: 8px;" colspan="2">{{ $data['loan.requested_term_months'] }}</td>
            </tr>
            <tr>
                <td class="font-bold" style="padding-bottom: 2px;" colspan="2">Balloon Amount</td>
            </tr>
            <tr>
                <td style="padding-bottom: 8px;" colspan="2">{{ $data['loan.requested_balloon'] }}</td>
            </tr>
            <tr>
                <td class="font-bold" style="padding-bottom: 2px;" colspan="2">Additional Payments</td>
            </tr>
            <tr>
                <td style="padding-bottom: 8px;" colspan="2">{{ $data['cpdd.client_additional_payments'] }}</td>
            </tr>
        </table>
    </div>

    <div class="page">
        <h4 style="padding-bottom: 8px;">Your Priorities</h4>
        <p style="padding-bottom: 16px">
            These are the priorities uncovered in our communications:
        </p>
        <p style="padding-bottom: 16px">
            {{ $data['cpdd.priorities'] }}
        </p>

        <h4 style="padding-bottom: 8px;">Other Priorities</h4>
        <p style="padding-bottom: 16px">
            Do you have any other priorities to consider?
        </p>
        <p style="padding-bottom: 16px">
            {{ $data['cpdd.other_priorities'] }}
        </p>
    </div>

    <div class="page">
        <h2 style="padding-bottom: 8px;">Proposed Solution Summary</h2>
        <h4 style="padding-bottom: 8px;">The Applicants</h4>
        <h5 style="padding-bottom: 8px;">Borrowers</h5>
        <table style="margin-bottom: 16px;" class="width-full text-md color-gray">
            <tr>
                <td style="padding-bottom: 2px;">{{ $data['customer.name'] }}</td>
                <td class="text-right" style="padding-bottom: 2px;">{{ $data['customer.address'] }}</td>
            </tr>
            <tr>
                <td colspan="2" style="padding-bottom: 2px;">{{ $data['coapplicant.name'] }}</td>
            </tr>
        </table>

        <h4 style="padding-bottom: 8px;">Details of Proposed Credit</h4>
        <table style="margin-bottom: 16px;" class="width-full text-md color-gray">
            <tr>
                <td style="padding-bottom: 2px;">Lender</td>
                <td class="text-right" style="padding-bottom: 2px;">{{ $data['loan.lender'] }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px;">Finance Term</td>
                <td class="text-right" style="padding-bottom: 2px;">{{ $data['loan.term'] }} Months</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px;">Financed Amount</td>
                <td class="text-right" style="padding-bottom: 2px;">{{ $data['loan.amount_financed'] }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px;">Balloon</td>
                <td class="text-right" style="padding-bottom: 2px;">{{ $data['loan.balloon_amount'] }}</td>
            </tr>
        </table>

        <h4 style="padding-bottom: 8px;">Why I have recommended this product</h4>
        <p style="padding-bottom: 16px">
            After considering the information that you have provided including your financial circumstances, requirements
            and objectives, I believe this product is aligned with your requirements and objectives for the reasons
            outlined below. Please note that any undisclosed foreseeable changes to your circumstances may impact this
            recommendation. If you have any foreseeable changes to your circumstances that may impact your ability to
            meet the proposed contractual obligations please contact us to discuss them.
        </p>

        <p style="padding-bottom: 16px">
            {{ $data['cpdd.recommendation_reasoning'] }}
        </p>

        <h4 style="padding-bottom: 8px;">Estimated Fees Payable by you to the Financier</h4>
        <table style="margin-bottom: 4px;" class="width-full text-md color-gray">
            <tr>
                <td style="padding-bottom: 2px;">Establishment Fee</td>
                <td class="text-right" style="padding-bottom: 2px;">{{ $data['establishment_fee'] }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px;">Risk Fee</td>
                <td class="text-right" style="padding-bottom: 2px;">{{ $data['risk_fee'] }} Months</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px;">Personal Property Security Registration Fee</td>
                <td class="text-right" style="padding-bottom: 2px;">{{ $data['ppsr_fee'] }}</td>
            </tr>
            <tr>
                <td class="font-bold" style="padding-bottom: 2px;">Total Lender Fees</td>
                <td class="text-right font-bold" style="padding-bottom: 2px;">{{ $data['total_fees'] }}</td>
            </tr>
        </table>
        <p class="text-sm" style="padding-bottom: 16px">
            <span class="font-bold">Disclaimer:</span> We are required to disclose the above fees to you. These figures are estimates based on the
            lender and the product selected. There may be other fees payable to the financier and/or other parties.
            Some or all of these fees may be financed into the loan or you may elect to pay some or all of these
            fees upfront. The exact fees and charges applicable to your loan will be disclosed on the loan
            contract for you to consider before accepting.
        </p>

        <h4 style="padding-bottom: 8px;">Estimated Fees Payable by you to the Credit Representative</h4>
        <p style="padding-bottom: 16px">
            As disclosed in the Credit Guide and Quote document signed by you, I charge a fee for provided
            credit assistance. This fee is commonly referred to as an Origination Fee. This fee is only payable
            once per loan I provide assistance with. It is not payable if your application for finance is declined,
            or if you choose not to accept an approval. This fee is usually included in the financed amount of your
            loan and payable over the life of the loan. If finance, the fee will be disclosed in the disbursements
            section of the loan contract.
        </p>
        <table style="margin-bottom: 16px;" class="width-full text-md color-gray">
            <tr>
                <td style="padding-bottom: 2px;">Origination Fee</td>
                <td class="text-right" style="padding-bottom: 2px;">{{ $data['loan.origination_fee'] }}</td>
            </tr>
        </table>
    </div>

    <div class="page">
        <h4 style="padding-bottom: 8px;">Estimated Commission Payable by the lender to the Credit Representative</h4>
        <p style="padding-bottom: 16px">
            We may receive commissions from the lender where we have provided credit assistance to the applicant.
            These commissions are not payable by you. This commission may at times be passed on in full or in part,
            to our related entities or referrers.<br />
            In certain circumstances, some lenders may provide additional incentives to us. These incentives may be
            in the form of volume bonuses, conferences, training, marketing allowances, or other forms of incentives.
            The possible incentives are not ascertainable at this time.
        </p>
        <table style="margin-bottom: 16px;" class="width-full text-md color-gray">
            <tr>
                <td style="padding-bottom: 2px;">Commission</td>
                <td class="text-right" style="padding-bottom: 2px;">{{ $data['total_commission_payable'] }}</td>
            </tr>
        </table>

        <h4 style="padding-bottom: 8px;">Referral Fees</h4>
        <p style="padding-bottom: 16px">
            Where your business has been referred to us by one of our referral partners we will pay them a referral
            fee. In certain circumstances there may be a master agreement with an aggregator or dealer group which
            the referring partner belongs to. If that is the case, the referral fee will be paid to the aggregator
            or dealer group. This fee is not payable by you.
        </p>
        <table style="margin-bottom: 16px;" class="width-full text-md color-gray">
            <tr>
                <td style="padding-bottom: 2px;">Referral Partner</td>
                <td class="text-right" style="padding-bottom: 2px;">{{ $data['referral_partner_name'] }}</td>
            </tr>
            <tr>
                <td style="padding-bottom: 2px;">Fee Estimate</td>
                <td class="text-right" style="padding-bottom: 2px;">{{ $data['referral_commission'] }}</td>
            </tr>
        </table>
    </div>

    <div class="page">
        <h4 style="padding-bottom: 8px;">Frequently Asked Questions</h4>
        <h5 style="padding-bottom: 8px;">What is a balloon?</h5>
        <p style="padding-bottom: 16px">
            A balloon payment is a lump sum payment to the lender at the end of a loan term after all regular monthly
            repayments have been made. This allows you to repay only part of the principal of your loan over its term,
            reducing your monthly repayments in exchange for owing the lender a lump sum at the end of the loan term.
            Please be aware that balloon payments will accrues interest for the life of the loan until they are paid
            in full.
        </p>
        <h5 style="padding-bottom: 8px;">What is a break fee?</h5>
        <p style="padding-bottom: 16px">
            A break fee is a lender charge that may occur when a fixed-rate loan is paid out early, or where additional
            payments have been made onto the loan outside of the contract amounts. In some circumstance es, they may be
            quite high. Generally speaking, a break fee is payable when the financier’s cost of funds has come down since
            the inception of the loan. Break fees are different from early termination fees and discharge fees.
        </p>
        <h5 style="padding-bottom: 8px;">How are break fees calculated?</h5>
        <p style="padding-bottom: 16px">
            The reason there is a cost associated with breaking your fixed rate is that the lender will make a
            financial loss. Lenders calculate break costs by calculating the difference between the wholesale interest
            rate at the establishment of the loan and at the time of breaking, along with accounting for how much
            time remains on the fixed term. If the wholesale interest rate has not decreased, you may avoid paying
            break costs.
        </p>
        <h5 style="padding-bottom: 8px;">What is an early termination fee?</h5>
        <p style="padding-bottom: 16px">
            Some lenders will make you pay a penalty or early termination fee if you pay off your loan ahead of schedule.
            This would be in addition to any applicable Break Fee. This is to compensate them for the interest payments
            they don’t get to collect. Details of the early termination fee will be disclosed on your loan contract in
            most circumstances. The amount is usually a combination of a small set amount plus an amount that is prorated
            over the life of the loan.
        </p>
        <h5 style="padding-bottom: 8px;">What is a risk fee?</h5>
        <p style="padding-bottom: 16px">
            A risk fee is a fee some lenders may charge when they decide to approve an application for a customer who has
            an application profile that fits into a riskier bucket. This can be caused due to many factors, including
            credit history, banking conduct, and previous loan repayment history.
        </p>
    </div>
@endsection
