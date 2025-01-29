<?php

declare(strict_types=1);

namespace Database\Seeders\Tenant\App;

use App\Models\Application\ReferralHubAgreementTerms;
use Illuminate\Database\Seeder;

class ReferralHubAgreementTermsSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->isProduction()) {
            ReferralHubAgreementTerms::factory()->create([
                'name' => 'Referral Agreement',
                'available' => true,
                'content' => '<div><strong>Referral Agreement</strong> dated {{ $currentDate }}</div>
<br/>
<div><strong>Parties</strong></div>
<ul>
    <li>The person or persons specified in Item 1 of the Details (<strong>Broker</strong>)</li>
    <li>The person or persons specified in Item 2 of the Details (<strong>Referrer</strong>)</li>
</ul>
<div><strong>Introduction</strong></div>
<ul style="list-style-type: upper-alpha">
    <li>
        @if (! $isReferralHubCreditLicenseHolder)
            The Broker is an authorised credit representative of <strong>{{ $referralHubEntityName }}</strong>
            and conducts a finance broking business.
        @else
            The Broker holds an Australian Credit License and conducts a finance broking business under an agreement with LMG Broker Services.
        @endif
    </li>
    <li>
        The Referrer conducts the Referrer’s Business and may refer Customers to the Broker, for the Broker to contact
        the Customer to discuss the potential provision of Credit Services to the Customer, on the terms of this Agreement.
    </li>
</ul>
<div>
    <strong>It is agreed</strong>

    <p>
        The Broker and the Referrer have agreed that the Referrer may provide Referrals to the Broker on the terms set
        out in the Details in Schedule 1 and subject to the Agreed Terms in Schedule 2.
    </p>
</div>
<div>
    <strong>Schedule 1</strong>
    <br/>
    &nbsp;<strong>Details</strong>

    <table style="width: 100%">
        <tbody>
        <tr>
            <td style="width: 10%">Item 1</td>
            <td><strong>Broker</strong></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td>Name:</td>
            <td>{{ $referralHubEntityName }}</td>
        </tr>
        <tr>
            <td></td>
            <td>ABN:</td>
            <td>{{ $referralHubAbn }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Address:</td>
            <td>{{ $referralHubAddress }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Email:</td>
            <td>{{ $referralHubEmailAddress }}</td>
        </tr>
        <tr>
            <td>Item 2</td>
            <td><strong>Referrer</strong></td>
            <td></td>
        </tr>
        <tr>
            <td></td>
            <td>Name:</td>
            <td>{{ $referrerEntityName }}</td>
        </tr>
        <tr>
            <td></td>
            <td>ABN:</td>
            <td>{{ $referrerAbn }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Address:</td>
            <td>{{ $referrerAddress }}</td>
        </tr>
        <tr>
            <td></td>
            <td>Email:</td>
            <td>{{ $referrerEmail }}</td>
        </tr>
        </tbody>
    </table>
    <table style="width: 100%">
        <tbody>
        <tr>
            <td style="width: 10%">Item 3</td>
            <td><strong>Referrer\'s Business</strong></td>
        </tr>
        <tr>
            <td></td>
            <td>The Referrer operates a {{ $referrerBusiness }} under the name {{ $referrerLegalName }}.</td>
        </tr>
        <tr>
            <td>Item 4</td>
            <td><strong>Referral Fees and payment terms</strong></td>
        </tr>
        <tr>
            <td></td>
            <td><em>Refer to Referral Fees listed at the top of this page.</em></td>
        </tr>
        <tr>
            <td></td>
            <td>
            The Broker has no obligation to pay Referral Fees to the Referrer unless and until the Broker has
                actually received payment in cleared funds in respect of that particular Settled Loan.
            </td>
        </tr>
        </tbody>
    </table>
</div>
<div>
    <strong>Schedule 1</strong>
    <br/>
    &nbsp;<strong>Agreed Terms</strong>

    <ol>
        <li><strong>Referrals</strong></li>
        <ol>
            <li>The activities to be conducted by the Referrer under this Agreement are limited to</li>
            <ol>
                <li>informing Customers that the Broker is able to provide Credit Services; and</li>
                <li>providing the Broker with the following information within 5 Business Days of the Referrer
                    informing a Customer that the Broker is able to provide Credit Services:
                </li>
                <ol style="list-style-type: lower-alpha">
                    <li>the names and contact details of the Customer; and</li>
                    <li>a brief description of the purposes for which the Customer may require Credit Services.</li>
                </ol>
            </ol>
            <li>When referring a Customer to the Broker, the Referrer must:</li>
            <ol>
                <li>only inform the Customer that the Broker is able to provide Credit Services;</li>
                <li>not provide any recommendations or advice concerning, or details of, the Financial Products in
                    respect of which the Broker is able to provide Credit Services;
                </li>
                <li>at the same time as the Referrer informs a Customer that the Broker is able to provide Credit
                    Services, inform the Customer that the Referrer is receiving the Referral Fees from the Broker,
                    the details of the Referral Fees and any other benefits to be received by the Referrer;
                </li>
                <li>
            provide the Broker with the information described in clause 1.1(2), in the manner and form
                    specified by the Broker; and
                </li>
                <li>
            comply with the NCCP Act and all laws.
                </li>
            </ol>
            <li>
            The Referrer must obtain written consent from the Customer prior to providing the Broker with the
                information described in clause 1.1(2).
            </li>
            <li>
            The Referrer must not require the Customer to pay a fee, or provide any other consideration or
            benefit, to any person (including the Referrer) in relation to a Referral.
            </li>
            <li>
            The Referrer is not obliged to submit Referrals to the Broker or do business with the Broker.
            </li>
        </ol>
        <li><strong>Referral Fees</strong></li>
        <ol>
            <li>
            Subject to the Referrer complying with its obligations under this Agreement, the Broker must pay the
                Referral Fees to the Referrer in respect of Referrals that result in Settled Loans in accordance with
                Item 4 of the Details.
            </li>
            <li>
            The Broker may deduct from the Referral Fees any amounts owing to the Broker by the Referrer.
            </li>
            <li>
            The Referrer must pay to the Broker on demand any amounts which the Broker is required to repay in
                connection with a Settled Loan with respect to which the Referrer has received Referral Fees, up to the
                amount of the Referral Fees paid to the Referrer in relation to that Settled Loan.
            </li>
            <li>
            The Broker may, in its discretion, by 30 days written notice to the Referrer change the amount or manner
                of calculation of the Referral Fees.
            </li>
        </ol>
        <li>
            <strong>Referrer’s warranties and obligations</strong>
        </li>
        <ol>
            <li>
            The Referrer warrants and undertakes to the Broker, on the date of this Agreement and each time a
                Referral is made, that the Referrer:
            </li>
            <ol>
                <li>has complied with its obligations in clause 1</li>
                <li>is not banned from making Referrals or engaging in any other Credit Activity under:</li>
                <ol style="list-style-type: lower-alpha">
                    <li>any law of a state or territory of Australia; or</li>
                    <li>a banning order or disqualification order under Part 2-4 of the NCCP Act;</li>
                </ol>
                <li>
            provides Referrals as a matter incidental to the carrying on of the Referrer’s Business (which is
                    not principally making contact with persons for the purpose of giving their names or other details
                    to another person); and
                </li>
                <li>
            does not conduct a business as part of which the referrer contacts persons face-to-face from
            <strong>non-standard business premises</strong> (as that term is defined in the NCCP Act).
                </li>
            </ol>
            <li>The Referrer must:</li>
            <ol>
                <li>
            maintain any licences or approvals necessary to conduct the Referrer’s Business and make Referrals;
                </li>
                <li>
            obtain all the necessary consents from individuals to enable the Broker and the Loan Market Group
                    to comply with the Privacy Act 1988 (Cth);
                </li>
                <li>
            comply with all reasonable and lawful directions of the Broker;
                </li>
                <li>
            act with utmost good faith in all its dealings with the Broker and not provide any information to
                    the Broker that is inaccurate, misleading or incomplete; and
                </li>
                <li>
            subject to its disclosure obligations to Customers, keep the terms of this Agreement and any
                    information acquired or developed in connection with this Agreement (excluding publicly available
                    information) strictly confidential and not disclose it to third parties without the prior written
                    consent of the Broker.
                </li>
            </ol>
            <li>
            The Referrer must not (except solely in connection with providing services to the Customer as part of
                the Referrer’s Business):
            </li>
            <ol>
                <li>
            make any representations to Customers about their prospects of obtaining a Financial Product or the
                    terms of a Financial Product; or
                </li>
                <li>
            deal directly with any financier in relation to any Customer referred to the Broker.
                </li>
            </ol>
        </ol>
        <li><strong>Termination</strong></li>
        <ol>
            <li>
            Either party may terminate this Agreement without cause by giving not less than 14 days’ notice in
                writing to the other party. This Agreement terminates at the expiration of the period of notice.
            This termination by notice does not affect any claim either party may have against the other arising
                out of the terms of this Agreement at the date of the termination.
            </li>
            <li>
            Either party may immediately terminate this Agreement if the other party:
            </li>
            <ol>
                <li>
            breaches this Agreement and fails to remedy the breach within <strong><em>5 Business
                            Days</em></strong>
            of being given written notice of the breach;
                </li>
                <li>
            is fraudulent or commits any gross negligence or gross misconduct under this Agreement; or
                </li>
                <li>
            is subject to an Insolvency Event.
                </li>
            </ol>
            <li>
            On termination of this Agreement, (except termination by the Broker under clause 4.2) the Broker must
                continue to pay the Referral Fees to the Referrer in respect of Referrals that result in Settled Loans
                prior to the date of termination.
            </li>
            <li>
            The Broker’s obligation to continue paying Referral Fees ends if clauses 4.2(2) or 4.2(3) apply (even
                if the act, omission or event occurs after the date of termination).
            </li>
        </ol>
        <li><strong>Indemnity</strong></li>
        <ol>
            <li>
            The Referrer indemnifies the Broker and the Loan Market Group against all losses, liabilities and
            costs (including legal costs on a full indemnity basis) incurred by the Broker or the Loan Market
                Group arising directly or indirectly as a result of or in connection with:
            </li>
            <ol>
                <li>
            a breach by the Referrer of this Agreement; and
                </li>
                <li>
            any act or omission of the Referrer (including any warranty, promise or representation made by the
                    Referrer).
                </li>
            </ol>
        </ol>
        <li><strong>GST</strong></li>
        <ol>
            <li>
            The Broker and the Referrer warrant to each other that they will be registered for GST at all times
                during the Term. The Broker and the Referrer must notify each other if they cease to be registered for
                GST at any time during the Term.
            </li>
            <li>
            Regardless of any other provision of this Agreement, if a GST is imposed on any <em>Supply</em> made
                under or
                in accordance with this Agreement, to:
            </li>
            <ol>
                <li>
            the Broker by the Referrer, the amount that the Broker; or
                </li>
                <li>
            the Referrer by the Broker, the amount which the Referrer;
                </li>
                <li>
            must pay for the <em>Supply</em> increases by the amount of the GST.
                </li>
            </ol>
            <li>
            A party’s right to payment under this Agreement for any <em>Taxable Supply</em> is subject to a valid
            <em>Tax Invoice</em> being delivered to the party liable to pay for the <em>Taxable Supply.</em>
            </li>
            <li>
                If the Referrer makes any <em>Supplies</em> to the Broker under this Agreement, the Broker may issue
            <em>Tax Invoices</em> and <em>Adjustment Notes</em> on behalf of the Referrer in accordance with the
            <em>A New Tax System (Goods and Services Tax) Act 1999 Classes of Recipient Created Tax Invoices
                    Determination (No. 1) 2000.</em>
            Where the Broker does so:
            </li>
            <ol>
                <li>
            it must provide the Referrer with prior written notice;
                </li>
                <li>
            the Referrer must not issue <em>Tax Invoices</em> and <em>Adjustment Notes</em> in relation
                    to the same <em>Supplies</em>.
                </li>
            </ol>
            <li>
            Expressions in italics in this clause 6 bear the same meaning as those expressions in the GST Act.
            </li>
        </ol>
        <li><strong>Notices</strong></li>
        <ol>
            <li>
            A notice or other communication connected with this Agreement (<strong>Notice</strong>) has no legal
                effect unless it is in writing. In addition to any other method of service provided by law, the Notice
                may be:
            </li>
            <ol>
                <li>
            sent by e-mail to the e-mail address of the addressee; or
                </li>
                <li>
            sent by prepaid post or delivered to the address of the addressee set out in this Agreement or
            subsequently notified by the addressee to the other parties in writing.
                </li>
            </ol>
            <li>
            A Notice must be treated as given and received, if:
                </li>
            <ol>
                <li>
            sent by post, on the 2nd Business Day (at the address to which it is posted) after posting;
                </li>
                <li>
            sent by e-mail before 5pm on a Business Day at the place of receipt, on the day it is sent or
            notified and otherwise on the next Business Day at the place of receipt; or
                </li>
                <li>
            otherwise delivered before 5pm on a Business Day at the place of delivery, upon delivery, and
                    otherwise on the next Business Day at the place of delivery.
                </li>
            </ol>
            <li>
            Despite clause 7.2(2) an e-mail message is not treated as given or received if the sender’s computer
                reports that the message has not been delivered, or it is not received in full within 3 hours after
                the transmission ends.
            </li>
            <li>
            A Notice sent or delivered in a manner provided by clause 7.1 must be treated as validly given to and
            received by the party to which it is addressed even if:
                </li>
            <ol>
                <li>
            the addressee has been liquidated or deregistered or is absent from the place at which the Notice
                    is delivered or to which it is sent; or
                </li>
                <li>
            the Notice is returned unclaimed.
                </li>
            </ol>
        </ol>
        <li><strong>Definitions and interpretation</strong></li>
        <ol>
            <li>
                <strong>Definitions</strong>
                <br/>
                In this Agreement, unless the contrary intention appears:
            </li>
            <ol>
                <li>
                    <strong>Agreement</strong> means this document, including the Details, this Schedule 2 and any
                    annexure to it;
                </li>
                <li>
                    <strong>Australian Credit License</strong> means an Australian credit licence as defined in section
                    35 of the NCCP Act that is issued by ASIC;
                </li>
                <li>
                    <strong>Business Day</strong> means a day that is not a Saturday, Sunday or any other day which is
                    a public holiday or a bank holiday in the place where an act is to be performed or a payment is to
                    be made;
                </li>
                <li>
                    <strong>Credit Activity</strong> means a relevant credit activity as defined in section 6 of the
                    NCCP Act;
                </li>
                <li>
                    <strong>Credit Representative</strong> means a person:
                </li>
                <ol style="list-style-type: lower-alpha">
                    <li>
            authorised as a credit representative of a holder of an Australian Credit Licence pursuant to
                        section 64 of the NCCP Act; or
                    </li>
                    <li>
            sub-authorised as a credit representative of a holder of an Australian Credit Licence pursuant
                        to section 65 of the NCCP Act;
                    </li>
                </ol>
                <li>
                    <strong>Credit Services</strong> means the provision of services to financiers and Customers
                    relating to the preparation and submission of applications for Financial Products;
                </li>
                <li>
                    <strong>Customer</strong> means a client or potential client of the Referrer that the Referrer
                    refers to the Broker in accordance with clause 1;
                </li>
                <li>
                    <strong>Financial Product</strong> means the financial products (including loans) that the Broker
                    offers or markets in connection with the business conducted by the Broker;
                </li>
                <li>
                    <strong>Insolvency Event</strong> means the happening of any of these events in relation to a party
            (<strong>Defaulting Party</strong>):
                    <ol style="list-style-type: lower-alpha">
                        <li>
            the Defaulting Party suspends payment of its debts;
                        </li>
                        <li>
            the Defaulting Party becomes an externally-administered body corporate under the
            <em>Corporations Act 2001;</em>
                        </li>
                        <li>
            a controller (as defined in section 9 of the <em>Corporations Act 2001</em>) is appointed
                            of any of the property of the Defaulting Party or any steps are taken for the appointment
                                                                                                      of a controller (but not where the steps taken are reversed or abandoned within 14 days);
                        </li>
                        <li>
            the Defaulting Party commits an act of bankruptcy; or
                        </li>
                        <li>
            the Defaulting Party is unable to pay its debts as and when they fall due;
                        </li>
                    </ol>
                </li>
                <li>
                    <strong>Loan Market Group</strong> means LMG Broker Services Pty Ltd and its Related Entities;
                </li>
                <li>
                    <strong>NCCP Act</strong> means the <em>National Consumer Credit Protection Act 2009</em> (Cth) and
            includes the National Credit Code contained in Schedule 1 of the NCCP Act;
                </li>
                <li>
                    <strong>Referral</strong> means a referral of a Customer to the Broker in accordance with clause 1;
                </li>
                <li>
                    <strong>Referral Fees</strong> means the fees specified in Item 4 of the Details;
                </li>
                <li>
                    <strong>Referrer\'s Business</strong> means the business described in Item 3 of the Details;
                </li>
                <li>
                    <strong>Related Entity</strong> has the meaning given in section 9 of the <em>Corporations Act
                        2001;</em>
                </li>
                <li>
                    <strong>Settled Loan</strong> means an agreement between a financier and a Customer in respect of a
                    Financial Product that is entered into as a result of an application submitted by the Broker on
                    behalf of the Customer for which the Customer has made a draw down; and
                </li>
                <li>
                    <strong>Term</strong> means the period from the date of execution of this Agreement until it is
                    terminated in accordance with its terms.
                </li>
            </ol>
            <li>
                <strong>Interpretation</strong>
            </li>
            <ol>
                <li>
                    Reference to:
                </li>
                <ol style="list-style-type: lower-alpha">
                    <li>
                        one gender includes the others;
                    </li>
                    <li>
                        the singular includes the plural and the plural includes the singular;
                    </li>
                    <li>
                        a person includes a body corporate;
                    </li>
                    <li>
                        a party includes the party’s executors, administrators, successors and permitted assigns;
                    </li>
                    <li>
                        a thing includes the whole and each part of it separately;
                    </li>
                    <li>
                        a statute, regulation, code or other law or a provision of any of them includes:
                    </li>
                    <ol style="list-style-type: lower-roman">
                        <li>
                            any amendment or replacement of it; and
                        </li>
                        <li>
                            another regulation or other statutory instrument made under it, or made under it as amended
                            or replaced; and
                        </li>
                    </ol>
                    <li>
                        dollars means Australian dollars unless otherwise stated.
                    </li>
                </ol>
                <li>
                    "Including" and similar expressions are not words of limitation.
                </li>
                <li>
                    Where a word or expression is given a particular meaning, other parts of speech and grammatical
                    forms of that word or expression have a corresponding meaning.
                </li>
                <li>
                    Headings and any table of contents or index are for convenience only and do not form part of this
                    Agreement or affect its interpretation.
                </li>
                <li>
                    A provision of this Agreement must not be construed to the disadvantage of a party merely because
                    that party was responsible for the preparation of this Agreement or the inclusion of the provision
                    in this Agreement.
                </li>
                <li>
                    If an act must be done on a specified day which is not a Business Day, it must be done instead on
                    the next Business Day.
                </li>
            </ol>
            <li>
                <strong>Parties</strong>
            </li>
            <ol>
                <li>
                    If a party consists of more than 1 person, this Agreement binds each of them separately and any 2
                    or more of them jointly.
                </li>
                <li>
                    An obligation, representation or warranty in favour of more than 1 person is for the benefit of
                    them separately and jointly.
                </li>
                <li>
                    A party which is a trustee is bound both personally and in its capacity as a trustee.
                </li>
            </ol>
        </ol>
        <li><strong>General provisions</strong></li>
        <ol>
            <li>
                Each party must promptly at its own cost do all things (including executing and if necessary delivering
                all documents) necessary or desirable to give full effect to this Agreement.
            </li>
            <li>
                This Agreement:
            </li>
            <ol>
                <li>
                    is the entire agreement and understanding between the parties on everything connected with the
                    subject matter of this Agreement; and
                </li>
                <li>
                    supersedes any prior agreement or understanding on anything connected with that subject matter.
                </li>
            </ol>
            <li>
                The Broker holds the rights under this Agreement expressed to be for the Loan Market Group as agent of
                and trustee for the members of the LMG, and each member of the Loan Market Group must be treated to
                this extent as a party to this Agreement.
            </li>
            <li>
                The Broker may transfer all or any part of its rights, interests, obligations or liabilities under this
                Agreement by assignment or by novation without prior notice to the Referrer. If the Broker elects to do
                so, the Referrer must upon request by the Broker execute any deed, agreement or notice of assignment
                acknowledging and agreeing to such assignment by the Broker, or an agreement or deed of novation (in a
                form prepared by the Broker), substituting a third party in the Broker’s place under this Agreement.
            </li>
            <li>
                This Agreement is personal to the Referrer and the Referrer must not assign this Agreement or any part
                of its obligations under this Agreement or permit a Disposal to occur without the Broker’s prior written
                consent.
            </li>
            <li>
                An amendment or variation to this Agreement is not effective unless it is in writing and signed by the
                parties.
            </li>
            <li>
                A party’s failure or delay to exercise a power or right does not operate as a waiver of that power or
                right.
            </li>
            <li>
                The exercise of a power or right does not preclude either its exercise in the future or the exercise of
                any other power or right.
            </li>
            <li>
                A waiver is not effective unless it is in writing.
            </li>
            <li>
                Waiver of a power or right is effective only in respect of the specific instance to which it relates
                and for the specific purpose for which it is given.
            </li>
            <li>
                Each party must pay its own costs and outlays connected with the negotiation, preparation and execution
                of this Agreement.
            </li>
            <li>
                The law of {{ $referralHubState }} governs this Agreement.
            </li>
            <li>
                The parties submit to the non-exclusive jurisdiction of the courts of {{ $referralHubState }} and of the
                Commonwealth of Australia.
            </li>
            <li>
                This Agreement may be executed in any number of counterparts. Each counterpart is an original but the
                counterparts together are one and the same agreement. This Agreement is binding on the parties on the
                exchange of executed counterparts.
            </li>
        </ol>
    </ol>
</div>',
            ]);
        }
    }
}
