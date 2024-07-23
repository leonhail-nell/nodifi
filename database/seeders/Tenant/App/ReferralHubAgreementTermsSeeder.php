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
                'content' => '<h2>Recital</h2>
            <ol class="type-A">
              <li>The Referrer operates a mortgage broking business.</li>
              <li>
                The Loan Writer either holds an ACL or is a Corporate Credit Representative and has the ability to
                provide Credit Activities.
              </li>
              <li>
                The Referrer has agreed to refer Clients to the Loan Writer and the Loan Writer has agreed to remunerate
                the Referrer for the referral, on the following terms and conditions.
              </li>
              <li>
                LMG has agreed to administer certain components of the referral arrangement between the Referrer and
                Loan Writer on the following terms and conditions.
              </li>
            </ol>
            <h2>Definitions</h2>
            <p>In this Agreement, unless the contrary intention appears:</p>
            <ul>
              <li>
                <strong>ACL</strong> means an Australian Credit Licence as referred to in section 29 of the National
                Consumer Credit Protection Act 2009 (Cth).
              </li>
              <li>
                <strong>Agreed Service</strong> means the services referred to in Item 3 of Schedule 1.
              </li>
              <li>
                <strong>Agreement</strong> means this agreement (as amended from time to time) and includes the Recitals
                and any Schedules and Annexures.
              </li>
              <li>
                <strong>Business Day</strong> means a day on which banks are open for business in Brisbane, Queensland,
                excluding a Saturday, Sunday or public holiday.
              </li>
              <li>
                <strong>Client</strong> means a client of the Referrer’s Business.
              </li>
              <li>
                <strong>Client Information</strong> means any personal information about a Client that the Referrer may
                provide to the Loan Writer in the course of, or in connection with, the referral of a Client to the Loan
                Writer, including any information contained in messages exchanged on the Micro Hub.
              </li>
              <li>
                <strong>Credit Assistance</strong> has the meaning given by section 8 of the National Consumer Credit
                Protection Act 2009 (Cth).
              </li>
              <li>
                <strong>GST</strong> means goods and services tax payable in relation to any supply in accordance with
                the A New Tax System (Goods and Services) Act 1999 and Regulations as amended from time to time.
              </li>
              <li>
                <strong>Micro Hub Agreement</strong> means the agreement entered into between LMG and the Loan Writer in
                relation to the Micro Hub.
              </li>
              <li>
                <strong>Micro Hub</strong> means the integrated loan and referral hub issued by LMG and/or any Related
                Body Corporate.
              </li>
              <li>
                <strong>Referral Fee</strong> means the fee payable to the Referrer pursuant to and calculated in
                accordance with clauses 5 and 6 of this Agreement.
              </li>
              <li>
                <strong>Referral Service</strong> means the service referred to in clause 3.
              </li>
              <li>
                <strong>Referred Client</strong> means a Client in respect of whom a Referral Request has been provided
                to the Loan Writer.
              </li>
              <li>
                <strong>Referrer’s Business</strong> means the mortgage broking business carried on by the Referrer.
              </li>
              <li>
                <strong>Related Body Corporate</strong> has the meaning given to that term in section 50 of the
                Corporations Act 2001.
              </li>
            </ul>
            <h2>Referral Service</h2>
            <ol>
              <li>
                The Referrer agrees that it may refer Clients to the Loan Writer to obtain an Agreed Service from the
                Loan Writer, and the referral must only consist of:
                <ol class="type-a">
                  <li>Informing the Client that the Loan Writer is able to provide the Agreed Service;</li>
                  <li>
                    Obtaining the Client’s consent to pass its name and contact details (“Client Details”) to the Loan
                    Writer;
                  </li>
                  <li>
                    Through the Micro Hub or in any other manner approved by LMG, passing on the Client Details to the
                    Loan Writer within 5 Business Days; and
                  </li>
                  <li>
                    Where required by the LMG Policies, disclosing to the Client that the Referrer receives a Referral
                    Fee in respect of the Referral Service. Such disclosure must occur at the same time the Referral
                    Service is provided and be in the same form as the Referral Service.
                  </li>
                </ol>
              </li>
            </ol>
            <h2>Referral Fee</h2>
            <ol start="2">
              <li>
                In consideration for the referrals by the Referrer, the Loan Writer agrees to pay the Referrer a
                Referral Fee (which is inclusive of GST) based on upfront fees and commission as set out in Item 4 of
                Schedule 1 on receipt by the Loan Writer of a valid tax invoice from the Referrer (Tax Invoice). Tax
                Invoices will be generated by the Referrer through the Micro Hub. It is the Referrer’s responsibility to
                generate Tax Invoices for all Referral Fees owing. The Referrer and Loan Writer agree that, absent
                manifest error, the Tax Invoice will be correct with respect to Referral Fee due and payable by the Loan
                Writer to the Referrer.
              </li>
              <li>
                The Referral Fee may be varied by LMG with 30 days’ prior written notice being provided to the Referrer
                and Loan Writer. The variation will be effective from the date specified in the notice provided that the
                variation will be ineffective to the extent that it operates to reduce any Referral Fee payable to the
                Referrer prior to service of the notice.
              </li>
              <li>
                Notwithstanding clauses 5 and 6 above, the Referrer acknowledges that the Loan Writer’s obligations to
                pay a Referral Fee for a referral is subject to the Loan Writer’s entitlement to receive and the actual
                receipt of the upfront fees or commission from the Referred Client or product issuer.
              </li>
              <li>
                The Loan Writer acknowledges that LMG may hold funds on behalf of the Loan Writer pursuant to the Micro
                Hub Agreement (Available Funds). During the Term, the Loan Writer irrevocably appoints LMG as its agent
                to pay any Referral Fee owing to the Referrer under any Tax Invoice. The Loan Writer authorises LMG to
                effect such payment immediately upon a Tax Invoice being generated by the Referrer, or at such other
                time LMG considers appropriate in its absolute discretion. LMG will not be required to make such payment
                if the sum of the payment exceeds the Available Funds. LMG will not be liable or responsible for failing
                to make any payment to the Referrer, and to the extent any Tax Invoices remain outstanding, the Referrer
                agrees that it only has recourse against the Loan Writer for any losses or claims incurred as a result.
              </li>
              <li>
                If for any reason the Loan Writer is required to repay any of the fees or commissions referred to in
                clause 5 to a product issuer (Clawed Back Commission), then the Referrer shall refund to the Loan Writer
                the whole or part of any Referral Fees it has received from the Loan Writer in respect of the Clawed
                Back Commission. Until the Clawed Back Commission is repaid or offset in accordance with clause 9, it
                represents an amount due and payable by the Referrer to the Loan Writer.
              </li>
              <li>
                The Loan Writer shall be entitled to offset any amount owed by the Referrer to the Loan Writer under
                clause 8 against payment of any future Referral Fees to the Referrer. The Referrer and Loan Writer agree
                that LMG is entitled to include any Clawed Back Commission as a deduction in any Tax Invoices generated
                by the Micro Hub.
              </li>
              <li>
                Apart from the Referral Fee, the Referrer is not entitled to any other commission, benefits or other
                remuneration from the Loan Writer or LMG, or in relation to the Referral Service, and it must bear any
                expenses incurred in complying with its obligations under this Agreement.
              </li>
              <li>
                If LMG reasonably considers that there has been an error in a Tax Invoice generated by the Micro Hub, it
                must inform the Referrer and Loan Writer and provide particulars of the error. The Referrer or Loan
                Writer will be liable to the other for an amount which represents an overpayment or underpayment in
                Referral Fees or Clawed Back Commissions (as the case may be), and the Referrer and Loan Writer agree
                that LMG may adjust an amount in any Tax Invoice which is required to reflect the underpayment or
                overpayment amount.
              </li>
            </ol>
            <h2>Referral Fee</h2>
            <ol start="10">
              <li>
                The Referrer will observe, and ensures that its employees and agents observe, the provisions governing
                its conduct as set out in this Agreement.
              </li>
              <li>
                The Referrer:
                <ul>
                  <li>
                    Agrees to comply with any policies and procedures implemented by LMG in relation to the Referral
                    Service (LMG Policies);
                  </li>
                  <li>
                    Agrees to maintain in force at all times during the Term professional indemnity insurance with an
                    insurer for such minimum sum insured as approved by LMG;
                  </li>
                  <li>
                    Must not bind, represent that it has authority to act on behalf of, or otherwise make any
                    representations or warranties on behalf of, the Loan Writer or LMG; or
                  </li>
                  <li>Must not represent or hold itself out as an agent or employee of the Loan Writer or LMG.</li>
                </ul>
              </li>
              <li>
                The Referrer shall in respect of all matters contemplated by this Agreement:
                <ul>
                  <li>
                    Comply with all relevant laws and regulations, and all circulars, regulatory guides, class orders
                    and guidelines issued by the Australian Securities and Investments Commission; and
                  </li>
                  <li>
                    Conduct the Referrer’s Business and all referrals in a proper and efficient manner and observe
                    accepted ethical standards.
                  </li>
                </ul>
              </li>
              <li>
                The Referrer will observe, and ensures that its employees and agents observe, the provisions governing
                its conduct as set out in this Agreement.
              </li>
            </ol>
            <h2>Liability</h2>
            <ol start="14">
              <li>
                Notwithstanding any other term of this Agreement, and to the maximum extent permitted by law, LMG’s
                aggregate liability under or in connection with this Agreement will be limited to an amount which is no
                greater than:
                <ul>
                  <li>$10,000; and</li>
                  <li>
                    The total amount of Referral Fees paid or owing to the Referrer in the 12 months preceding the date
                    on which the claim giving rise to the liability arose.
                  </li>
                </ul>
              </li>
              <li>
                No party will be liable for any indirect, incidental, special or consequential loss or damage, loss of
                profits or anticipated profits, economic loss, loss of business opportunity or loss of data irrespective
                of whether the party had been advised of or knew of the possibility of the loss or damage.
              </li>
            </ol>
            <h2>Restraint</h2>
            <ol start="16">
              <li>
                The Loan Writer agrees to the Referrer that, it will not during the Restraint Periods, either directly
                or indirectly, do or engage in any of the following, without the Referrer’s prior written consent:
                <ul>
                  <li>
                    Contact, approach, market to, canvass or solicit business from a Referred Client, other than where
                    it solely relates to the provision of the Agreed Services; or
                  </li>
                </ul>
              </li>
              <li>
                The agreement by the Loan Writer in clause 21 applies to it acting in any capacity including:
                <ol class="type-a">
                  <li>Either alone or in partnership or association with another person;</li>
                  <li>As principal, agent, representative, financier, director, officer or employee;</li>
                  <li>As member, shareholder, debenture holder, note holder or holder of any other security; or</li>
                  <li>As trustee of or as a consultant or adviser to any person.</li>
                </ol>
              </li>
              <li>
                Clause 22 and 23 have effect during the Restraint Period as comprising each of the separate provisions
                which results from each combination of a capacity referred to in clause 22, a category of conduct
                referred to in clause 21, a period referred to in clause 24. Each of these separate provisions operates
                during the Restraint Period concurrently and independently. If any separate provision is unenforceable,
                illegal or void that provision is severed and the other separate provisions remain in force during the
                Restraint Period.
              </li>
              <li>
                Restraint Period means:
                <ol class="type-a">
                  <li>
                    A period of 12 months after the date this Agreement is terminated in accordance with clause 25
                    (Term);
                  </li>
                  <li>A period of 6 months after the end of the Term; and</li>
                  <li>A period of 3 months after the end of the Term.</li>
                </ol>
              </li>
            </ol>
            <h2>Termination</h2>
            <ol start="20">
              <li>
                Termination
                <ol>
                  <li>
                    <strong>Termination by LMG</strong>
                    <p>This Agreement may be immediately terminated by LMG where:</p>
                    <ol class="type-a">
                      <li>
                        Either the Loan Writer or Broker are in breach of this Agreement (Defaulting Party) and, where
                        such breach is capable of remedy, the Defaulting Party has failed to remedy the breach to the
                        satisfaction of LMG within 14 days after receiving written notice of the breach from LMG;
                      </li>
                      <li>
                        The Referrer ceases to hold any consents, authority or licence necessary for the Referrer to
                        carry on the Referrer’s Business;
                      </li>
                      <li>
                        The Loan Writer ceases to hold any consents, licenses or authorisations necessary for the Loan
                        Writer to provide the Agreed Services;
                      </li>
                      <li>
                        The Micro Hub is discontinued or LMG provides notice that it intends to discontinue some or all
                        of the Micro Hub;
                      </li>
                      <li>The Micro Hub Agreement is terminated or otherwise ceases; or</li>
                      <li>The Referral Service is or becomes inconsistent with the law.</li>
                    </ol>
                  </li>
                </ol>
              </li>
              <li>
                <strong>Termination by either party</strong>
                <p>
                  This Agreement may be terminated without cause by any party giving the others at least 30 days’ prior
                  written notice to the other party.
                </p>
              </li>
              <li>
                <strong>No further claim</strong>
                <p>
                  If this Agreement is terminated under clause 20.1(b), 15.1(c) or under clause 20.1(a) (but only if the
                  Referrer is the Defaulting Party) the Referrer has no further claim against the Loan Writer for any
                  Referral Fee, except for Referral Fees in arrears as at the date of termination where the Client has
                  actually become, or becomes, a Client of the Loan Writer. After the Term, the Loan Writer is
                  responsible for paying any and all Referral Fees owing to the Referrer.
                </p>
              </li>
              <li>
                On termination of this Agreement:
                <ol class="type-a">
                  <li>
                    The Loan Writer shall account for all Referral Fees in arrears within 60 days following termination.
                  </li>
                  <li>
                    The Referrer will return to the Loan Writer at its expense, all documentation and other information
                    provided to it by the Loan Writer.
                  </li>
                </ol>
              </li>
            </ol>
            <h2>General</h2>
            <ol start="24">
              <li>
                General
                <ol>
                  <li>
                    Notices
                    <p>
                      A notice or other communication connected with this Agreement (Notice) has no legal effect unless
                      it is in writing. In addition to any other method of service provided by law, the Notice may be:
                    </p>
                    <ol class="type-a">
                      <li>Sent by e-mail to the e-mail address of the addressee; or</li>
                      <li>
                        Sent by prepaid post or delivered to the address of the addressee set out in this Agreement or
                        subsequently notified by the addressee to the other parties in writing.
                      </li>
                    </ol>
                    <p>A Notice must be treated as given and received, if:</p>
                    <ol class="type-a">
                      <li>
                        Sent by post, on the 2nd Business Day (at the address to which it is posted) after posting;
                      </li>
                      <li>
                        Sent by e-mail before 5pm on a Business Day at the place of receipt, on the day it is sent or
                        notified and otherwise on the next Business Day at the place of receipt; or
                      </li>
                      <li>
                        Otherwise delivered before 5pm on a Business Day at the place of delivery, upon delivery, and
                        otherwise on the next Business Day at the place of delivery
                      </li>
                    </ol>
                  </li>
                  <li>
                    Entire Agreement
                    <p>
                      This Agreement constitutes the entire agreement between the parties with respect to its subject
                      matter, and contains all of the representations, warranties, covenants and agreements of such
                      parties and there are no oral statements, representations, undertakings, covenants or agreements
                      between the parties expressed or implied except as are herein contained.
                    </p>
                  </li>
                  <li>
                    Amendment
                    <p>
                      Subject to clause 5, any amendment to this Agreement must be in writing and signed by the parties.
                    </p>
                  </li>
                  <li>
                    Costs
                    <p>
                      Each party agrees to bear their own costs of and incidental to the preparation and execution of
                      this Agreement.
                    </p>
                  </li>
                  <li>
                    Governing Law
                    <p>
                      This Agreement shall be governed by and construed in accordance with the laws of Queensland. Each
                      party submits to the non-exclusive jurisdiction of courts exercising jurisdiction there.
                    </p>
                  </li>
                  <li>
                    Confidentiality
                    <p>
                      The terms of this Agreement and any information supplied under it (including without limitation
                      the Client Information) are strictly confidential and the Referrer and Loan Writer must not
                      disclose them to any third party to this agreement, other than as permitted herein, without the
                      prior written consent of LMG, provided that the Referrer and Loan Writer may disclose information:
                    </p>
                    <ol class="type-a">
                      <li>
                        To the extent that they are legally required to do so by any governmental agency or
                        instrumentality acting within its powers or to comply with applicable law or regulation;
                      </li>
                      <li>To the extent required to comply with its obligations under this Agreement; or</li>
                      <li>
                        Which is in or becomes part of the public domain other than through breach of this Agreement
                      </li>
                    </ol>
                  </li>
                  <li>
                    Severance
                    <p>
                      Wherever possible, each provision of this Agreement is to be interpreted in such a manner as to be
                      effective and valid under the proper law of this Agreement. If any provision of this Agreement or
                      the application thereof to any party or circumstance is prohibited by or is invalid by law, that
                      provision is ineffective to the extent of such prohibition or invalidity only and the operation of
                      the balance of this Agreement is not affected.
                    </p>
                  </li>
                  <li>
                    Relationship
                    <p>
                      The relationship created by this Agreement shall not be construed to create any legal relationship
                      of employment, joint venture, agency or partnership. The Referrer is not, and will not become, a
                      representative of the Loan Writer or LMG as a result of entering into this Agreement.
                    </p>
                  </li>
                  <li>
                    Assignment
                    <p>
                      The Loan Writer or Referrer cannot validly assign any right or benefit under this Agreement
                      without the prior written consent of LMG.
                    </p>
                  </li>
                </ol>
              </li>
            </ol>',
            ]);
        }
    }
}
