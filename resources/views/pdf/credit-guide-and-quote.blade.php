@extends('pdf.shared.layout')

@section('head')
    <style>
        .gray-box {
            background-color: #F0F0F0;
            padding: 16px;
            min-height: 646px;
        }
    </style>
@endsection

@section('content')
    <div class="page-with-header">
        <p class="text-sm" style="margin-bottom: 12px;">References to the <span class="font-bold">licensee, we, our, us</span> in this document mean <span class="font-bold">{{ $licenseeName }} ABN {{ $licenseeAbn }}</span> and its related entities. References to <span class="font-bold">the broker</span> in this document mean the person or business who is providing credit assistance, either as a licensee, employee of the licensee, or as an authorised credit representative of the licensee.</p>

        <h2 style="margin-bottom: 8px;">Overview</h2>

        <p class="text-sm" style="margin-bottom: 8px;"><span class="font-bold">The Licensee</span> is a licensed provider of credit assistance under the National Consumer Credit Protection Act 2009. <span class="font-bold">Australian Credit Licence Number {{ $licenseeAcl }}</span>.</p>

        <p class="text-sm" style="margin-bottom: 12px;">This Credit Guide contains information to help you in deciding whether to engage the licensee and its related entities to provide you with Credit Assistance.</p>

        <h2 style="margin-bottom: 8px;">Services we provide</h2>

        <p class="text-sm" style="margin-bottom: 8px;">We provide assistance with obtaining secured and unsecured finance via our panel of accredited financiers. We refer to this as providing credit assistance.</p>

        <p class="text-sm" style="margin-bottom: 12px;">In some instances, we may also provide a support service to both regulated and non-regulated partners where we process credit applications for their customers. Our partners must inform you of this relationship, where the support services are used.</p>

        <h2 style="margin-bottom: 8px;">Financiers we use</h2>

        <p class="text-sm" style="margin-bottom: 8px;">We assess the needs of every client on an individual basis. From our large panel, below is the top 6 lenders whose products are commonly most suitable for our clients:</p>

        <table style="margin-bottom: 12px;">
            <tr>
                <td class="text-center" style="width: 33%;"><p class="text-sm">{{ $licenseeLender1 }}</p></td>
                <td class="text-center" style="width: 33%;"><p class="text-sm">{{ $licenseeLender2 }}</p></td>
                <td class="text-center" style="width: 33%;"><p class="text-sm">{{ $licenseeLender3 }}</p></td>
            </tr>
            <tr>
                <td class="text-center" style="width: 33%;"><p class="text-sm">{{ $licenseeLender4 }}</p></td>
                <td class="text-center" style="width: 33%;"><p class="text-sm">{{ $licenseeLender5 }}</p></td>
                <td class="text-center" style="width: 33%;"><p class="text-sm">{{ $licenseeLender6 }}</p></td>
            </tr>
        </table>

        <h2 style="margin-bottom: 8px;">Our credit assistance obligations</h2>

        <p class="text-sm" style="margin-bottom: 8px;">We are required by law to ensure that any credit product with which we assist you can be deemed “not unsuitable” for you. To help us determine a credit is not unsuitable we must make an assessment that :</p>

        <ul class="list text-sm" style="margin-bottom: 12px;">
            <li>You can meet your financial obligations under the credit contract we provide credit assistance in obtaining without substantial hardship; and</li>
            <li>The credit meets your requirements and objectives.</li>
        </ul>

        <h2 style="margin-bottom: 8px;">To help us make this assessment we will</h2>

        <ul class="list text-sm" style="margin-bottom: 8px;">
            <li>Make inquiries about your financial situation and requirements and objectives that we believe are relevant to the credit you are applying for; and</li>
            <li>Take reasonable steps to verify your financial information, including collecting evidence; and</li>
            <li>Use this information to determine whether the credit is unsuitable for you.</li>
        </ul>

        <p class="text-sm" style="margin-bottom: 8px;">Once we have completed our assessment, we will then use our broking expertise to find a product from our panel of financiers that meets your stated requirements and objectives.</p>

        <p class="text-sm" style="margin-bottom: 8px;">If we provide you with credit assistance, you can request a copy of this Preliminary Assessment on how we determined that any credit contract we assisted you with was not unsuitable for you.</p>

        <p class="text-sm" style="margin-bottom: 12px;">You may request this report up to 7 years after we provided you with this assistance. We will provide a copy of the assessment within 7 business days if we provided the assistance less than 2 years from your request. Otherwise, we will provide the copy within 21 business days.</p>

        <h2 style="margin-bottom: 8px;">Fees payable by you</h2>

        <p class="text-sm" style="margin-bottom: 12px;">Information relating to fees payable by you are disclosed in the Credit Quote section of this document.</p>
    </div>

    <div class="page-with-header">
        <h2 style="margin-bottom: 8px;">Commission</h2>

        <p class="text-sm" style="margin-bottom: 8px;">The licensee and/or its employees, or Directors, or its related entities, may receive commissions from a credit provider where we have provided credit assistance to the applicant. These commissions are not fees payable by you.</p>

        <p class="text-sm" style="margin-bottom: 8px;">This commission may at times be passed on in full, or in part, to our related entities.</p>

        <p class="text-sm" style="margin-bottom: 8px;">In the event we have provided a support service to a partner, as described in the Services we Provide section of this document, we may charge that partner a fee for that service. That fee is not payable by you. The fee is not ascertainable at this time. You can obtain additional information about this by asking us.</p>

        <p class="text-sm" style="margin-bottom: 8px;">In certain cases, some lenders may also provide additional incentives to us. These incentives may be in the form of volume bonuses, conferences, training and marketing allowances, or other forms of incentives. The possible incentives are not ascertainable at this time.</p>

        <p class="text-sm" style="margin-bottom: 12px;">For more information relating to how the commission is calculated, including a reasonable estimate of commission payable, please ask us. Full details will also be provided in the Credit Proposal Disclosure Document we provide if we submit a loan application to a financier on your behalf.</p>

        <h2 style="margin-bottom: 8px;">Referral fees</h2>

        <p class="text-sm" style="margin-bottom: 12px;">In some cases, your business may have been referred to us from a third party. We deal with both regulated non-regulated third-party referrers. Where this happens, we may pay a referral fee to these parties. If we do pay a referral fee, then: 1) they should have told you about this; and 2) we will either disclose the actual fee in the Credit Proposal Disclosure Document we send to you or we will instruct you that, if you want to know, you can ask us about the fees and we will tell you how much was paid and how it was worked out.</p>

        <h2 style="margin-bottom: 8px;">Conflict of interest</h2>

        <p class="text-sm" style="margin-bottom: 8px;">While we have other services in our business that would benefit our clients, you are under no obligation to use these services.</p>

        <h2 style="margin-bottom: 8px;">What if you are not happy with our service?</h2>

        <p class="text-sm" style="margin-bottom: 8px;">We always work hard to build strong and lasting relationships with our valued customers. By listening to your feedback, not only can we address any immediate concerns you may have, we will also continually improve our products and services.</p>

        <p class="text-sm" style="margin-bottom: 8px;">If at any time you feel we have not met your expectations, or you have a complaint about our service, please contact the broker and speak to a manager so we can work towards a fair resolution.</p>

        <p class="text-sm" style="margin-bottom: 12px;">If you are not satisfied with the response you receive, you may formally lodge your complaint with a complaints officer in our Internal Dispute Resolution Team. We have three ways you can contact our complaints officers:</p>

        <ul class="list text-sm" style="margin-bottom: 8px">
            <li>Telephone: {{ $idrPhone }}; or</li>
            <li>Email: {{ $idrEmail }}.</li>
        </ul>

        <p class="text-sm" style="margin-bottom: 8px;">If you choose to contact us by mail or email, please make sure you provide as much detail as possible about your complaint.</p>

        <p class="text-sm" style="margin-bottom: 8px;">We will try to deal with your complaint on the spot. However, if this is not possible, we will write to you to acknowledge your complaint within 5 business days.</p>

        <p class="text-sm" style="margin-bottom: 8px;">We will ensure we treat you fairly and will work to resolve your complaint as soon as possible. In the rare event we are still investigating your complaint after 45 days we will write to you to explain why and to let you know when we expect to have completed our investigation.</p>

        <p class="text-sm" style="margin-bottom: 12px;">When we have completed our investigation we will write to let you know the outcome and the reasons for our decision.</p>

        <h2 style="margin-bottom: 8px;">Taking it further</h2>

        <p class="text-sm" style="margin-bottom: 8px;">We hope that you will be satisfied with how we deal with your complaint. However, if your concerns remain unresolved, or you have not heard from us within 45 days, then you can lodge a complaint with the Australian Financial

        <p class="text-sm" style="margin-bottom: 8px;">Complaints Authority, or AFCA. AFCA provides fair and independent financial services complaint resolutions that are free to consumers. AFCA can be contacted by:

        <table>
            <tr>
                <td style="width: 50%;">
                    <ul class="list text-sm">
                        <li>Telephone: 1800 931 678</li>
                        <li>Online: www.afca.org.au</li>
                    </ul>
                </td>
                <td style="width: 50%;">
                    <ul class="list text-sm">
                        <li>Email: info@afca.org.au</li>
                        <li>Mail: PO Box 3, Melbourne, VIC, 3001</li>
                    </ul>
                </td>
            </tr>
        </table>
    </div>

    @if ($userIsCreditRep)
        <div class="page-with-header">
            <div class="gray-box">
                <h2 style="margin-bottom: 8px;">Our credit representatives</h2>

                <p class="text-sm" style="margin-bottom: 12px">We have appointed a number of credit representatives, both people and businesses, to provide credit services. Details of the credit representative you are dealing with are set out below. In some instances, the person assisting you may change during the assistance process. Where this happens, the information set out in this credit guide and quote remains relevant and applicable.</p>


                @if($partnerIsCreditRep)
                    <h2 style="margin-bottom: 8px">Credit representative business details</h2>

                    <table style="margin-bottom: 12px;">
                        <tr>
                            <td style="width: 33%;"><p class="text-sm font-bold">Business Name</p></td>
                            <td><p class="text-sm" style="margin-bottom: 4px">{{ $creditRepName }}</p></td>
                        </tr>
                        <tr>
                            <td style="width: 33%;"><p class="text-sm font-bold">Australian Business Number</p></td>
                            <td><p class="text-sm" style="margin-bottom: 4px">{{ $creditRepAbn }}</p></td>
                        </tr>
                        <tr>
                            <td style="width: 33%;"><p class="text-sm font-bold">Credit Representative Number</p></td>
                            <td><p class="text-sm" style="margin-bottom: 4px">{{ $creditRepCrn }}</p></td>
                        </tr>
                        <tr>
                            <td style="width: 33%;"><p class="text-sm font-bold">Phone Number</p></td>
                            <td><p class="text-sm" style="margin-bottom: 4px">{{ $creditRepPhone }}</p></td>
                        </tr>
                        <tr>
                            <td style="width: 33%;"><p class="text-sm font-bold">Address</p></td>
                            <td><p class="text-sm" style="margin-bottom: 12px">{{ $creditRepAddressLine1 }}<br />{{ $creditRepAddressLine2 }}</p></td>
                        </tr>
                    </table>
                @endif

                <h2 style="margin-bottom: 8px">Credit representative person details</h2>

                <table style="margin-bottom: 12px;">
                    <tr>
                        <td style="width: 33%;"><p class="text-sm font-bold">Name</p></td>
                        <td><p class="text-sm" style="margin-bottom: 4px">{{ $creditRepEmployeeName }}</p></td>
                    </tr>
                    @if ($creditRepEmployeeAbn)
                        <tr>
                            <td style="width: 33%;"><p class="text-sm font-bold">ABN</p></td>
                            <td><p class="text-sm" style="margin-bottom: 4px">{{ $creditRepEmployeeAbn }}</p></td>
                        </tr>
                    @endif
                    <tr>
                        <td style="width: 33%;"><p class="text-sm font-bold">Credit Representative Number</p></td>
                        <td><p class="text-sm" style="margin-bottom: 4px">{{ $creditRepEmployeeCrn }}</p></td>
                    </tr>
                    <tr>
                        <td style="width: 33%;"><p class="text-sm font-bold">Phone Number</p></td>
                        <td><p class="text-sm" style="margin-bottom: 4px">{{ $creditRepEmployeePhone }}</p></td>
                    </tr>
                    <tr>
                        <td style="width: 33%;"><p class="text-sm font-bold">Email Address</p></td>
                        <td><p class="text-sm" style="margin-bottom: 12px">{{ $creditRepEmployeeEmail }}</p></td>
                    </tr>
                </table>

                <h2 style="margin-bottom: 8px">Credit providers used by our credit representative</h2>

                <p class="text-sm" style="margin-bottom: 12px;">This section provides the details of the 6 most frequently used lenders by your credit representative over the last financial year. This is not intended to be a comprehensive list as there are other lenders on the current panel that may be utilised.</p>

                <table style="margin-bottom: 12px;">
                    <tr>
                        <td class="text-center" style="width: 33%;"><p class="text-sm">{{ $creditRepLender1 }}</p></td>
                        <td class="text-center" style="width: 33%;"><p class="text-sm">{{ $creditRepLender2 }}</p></td>
                        <td class="text-center" style="width: 33%;"><p class="text-sm">{{ $creditRepLender3 }}</p></td>
                    </tr>
                    <tr>
                        <td class="text-center" style="width: 33%;"><p class="text-sm">{{ $creditRepLender4 }}</p></td>
                        <td class="text-center" style="width: 33%;"><p class="text-sm">{{ $creditRepLender5 }}</p></td>
                        <td class="text-center" style="width: 33%;"><p class="text-sm">{{ $creditRepLender6 }}</p></td>
                    </tr>
                </table>

                <p class="text-sm" style="margin-bottom: 12px;">The information above is generated based on information available to our credit representative, so in some instances where 6 or less lenders have been used the field may be blank or there will be limited information, however you can request further details from your broker.</p>

                <h2 style="margin-bottom: 8px">Commission received by the credit representative</h2>

                <p class="text-sm" style="margin-bottom: 12px;">Your credit representative may receive all or part of the commissions and fees referred to above directly or indirectly from the licensee. You can obtain information from them about a reasonable estimate of those commissions and how the commissions are worked out.</p>

                <h2 style="margin-bottom: 8px">Credit representative other benefits</h2>

                <p class="text-sm" style="margin-bottom: 12px;">Your credit representative must maintain a centralised register recording all forms of gifts, hospitality, and other related remuneration. It is available to you upon request.</p>
            </div>
        </div>

        <div class="page-with-header">
            <div class="gray-box">
                <h2 style="margin-bottom: 8px">Fees payable by you to our credit representative</h2>

                <p class="text-sm" style="margin-bottom: 12px;">Your credit representative may charge a fee for their services. More details about the fees are noted in the Credit Quote section of this document.</p>

                <h2 style="margin-bottom: 8px">What if you are unhappy with our credit representative?</h2>

                <p class="text-sm" style="margin-bottom: 8px;">Our credit representatives always work hard to build strong and lasting relationships with their valued customers. By listening to your feedback, not only can they address any immediate concerns you may have, they will also continually improve their products and services.</p>

                <p class="text-sm" style="margin-bottom: 8px;">If at any time you feel our credit representative has not met your expectations, or you have a complaint about the service you have received, please contact the credit representative who has provided the credit assistance and speak to a manager so they can work towards a fair resolution. </p>

                <p class="text-sm" style="margin-bottom: 8px;">If you are not satisfied with the response you receive, you may formally lodge your complaint with a complaints officer in the Internal Dispute Resolution Team of the licensee (us). We have three ways you can contact our complaints officers:</p>

                <ul class="list text-sm" style="margin-bottom: 8px;">
                    <li>Telephone: {{ $idrPhone }}; or</li>
                    <li>Email: {{ $idrEmail }}.</li>
                </ul>

                <p class="text-sm" style="margin-bottom: 8px;">If you choose to contact us by email, please make sure you provide as much detail as possible about your complaint.</p>

                <p class="text-sm" style="margin-bottom: 8px;">We will try to deal with your complaint on the spot. However, if this is not possible, we will write to you to acknowledge your complaint within 5 business days.</p>

                <p class="text-sm" style="margin-bottom: 8px;">We will ensure we treat you fairly and will work to resolve your complaint as soon as possible. In the rare event we are still investigating your complaint after 45 days we will write to you to explain why and to let you know when we expect to have completed our investigation.</p>

                <p class="text-sm" style="margin-bottom: 12px;">When we have completed our investigation we will write to let you know the outcome and the reasons for our decision.</p>

                <h2 style="margin-bottom: 8px">Taking it further</h2>

                <p class="text-sm" style="margin-bottom: 8px;">We hope that you will be satisfied with how we deal with your complaint. However, if your concerns remain unresolved, or you have not heard from us within 45 days, then you can lodge a complaint with the Australian Financial</p>

                <p class="text-sm" style="margin-bottom: 8px;">Complaints Authority, or AFCA. AFCA provides fair and independent financial services complaint resolutions that are free to consumers. AFCA can be contacted by:</p>

                <ul class="text-sm list">
                    <li>Telephone: 1800 931 678</li>
                    <li>Online: www.afca.org.au</li>
                    <li>Email: info@afca.org.au</li>
                    <li>Mail: PO Box 3, Melbourne, VIC, 3001</li>
                </ul>
            </div>
        </div>
    @endif

    <div class="page-with-header">
        <h2 style="margin-bottom: 8px;">Credit quote</h2>

        <p class="text-sm" style="margin-bottom: 8px;">Before you are provided with credit assistance, your credit representative must provide you with a Credit Quote. This quote details the fee that may be payable by you to the credit representative, in return for the credit assistance they have provided.</p>

        <p class="text-sm" style="margin-bottom: 16px;">The maximum fee the credit representative will charge for providing credit assistance is $8,000 inclusive of GST. In most cases, the fee will be included in the finance amount of your loan and will be shown on the loan contract, unless you instruct the credit representative otherwise. This fee is only payable once per credit contract where the credit representative has provided credit assistance. In the event your loan application is declined, or you choose not to accept an approval offer, the fee is not payable. Before you accept and sign any loan contract, the exact amount of the fee applicable to the assistance provided will be fully disclosed. If you have any questions relating to this fee, please ask the credit representative. </p>

        <hr style="margin: 16px 0;" />

        <h2 style="margin-bottom: 8px;">Acknowledgement and acceptance</h2>

        <p class="text-sm" style="margin-bottom: 12px;">By signing this acknowledgement you are confirming that you have read and understand the Credit Guide and accept the Credit Quote.</p>

        <table>
            <tr>
                <td style="width: 33%"><p class="text-sm font-bold">Customer Name:</p></td>
                <td style="width: 66%"><p class="text-sm" style="margin-bottom: 24px;">{{ $customerName }}</p></td>
            </tr>

            <tr>
                <td style="width: 33%"><p class="text-sm font-bold">Signature:</p></td>
                <td class="text-bottom" style="width: 66%"><p style="margin-bottom: 24px; border-bottom: 1px solid #CCCCCC; height: 100%; color: white;">&nbsp;[[s|1]]</p></td>
            </tr>

            <tr>
                <td style="width: 33%"><p class="text-sm font-bold">Date Signed:</p></td>
                <td class="text-bottom" style="width: 66%"><p style="margin-bottom: 24px; border-bottom: 1px solid #CCCCCC; height: 100%; color: white;">&nbsp;[[d|1]]</p></td>
            </tr>
        </table>
    </div>
@endsection
