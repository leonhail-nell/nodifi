<!DOCTYPE html>
<html lang="en">
    <head>
        @include('pdf.shared.head-elements')

        <style>
            .checkbox {
                width: 16px;
                height: 16px;
                border: 2px solid #797979;
                border-radius: 4px;
                margin-right: 8px;
            }
        </style>
    </head>
    <body>
        <div style="padding: 32px 32px 0 32px;">
            <table style="margin-bottom: 54px;">
                <tr>
                    <td>
                        <img class="width-auto" style="height: 45px;" src="{{ $logoPath }}" />
                    </td>
                    <td>
                        <p class="text-right text-sm">{{ $headerLine1 }}</p>
                        <p class="text-right text-sm">{{ $headerLine2 }}</p>
                        <p class="text-right text-sm">{{ $headerLine3 }}</p>
                        <p class="text-right text-sm">{{ $headerLine4 }}</p>
                        <p class="text-right text-sm">{{ $headerLine5 }}</p>
                    </td>
                </tr>
            </table>


            <h1 style="padding-bottom: 4px;">Tax Invoice Request</h1>
            <p style="padding-bottom: 32px;">{{ $date }}</p>
            <p style="padding-bottom: 24px;">Prior to payment being completed please supply a copy of the tax invoice. To ensure payment can proceed please ensure all of the below details are included on the document.</p>

            <table style="margin-bottom: 24px;">
                <tr>
                    <td class="width-half">
                        <h2 style=" padding-bottom: 8px;">Invoice To</h2>
                        <p style="padding-bottom: 2px;">{{ $invoiceToLine1 }}</p>
                        <p style="padding-bottom: 2px;">{{ $invoiceToLine2 }}</p>
                        <p style="padding-bottom: 2px;">{{ $invoiceToLine3 }}</p>
                    </td>
                    <td class="width-half">
                        <h2 style="padding-bottom: 8px;">Delivery To</h2>
                        <p style="padding-bottom: 2px;">{{ $deliveryToLine1 }}</p>
                        <p style="padding-bottom: 2px;">{{ $deliveryToLine2 }}</p>
                        <p style="padding-bottom: 2px;">{{ $deliveryToLine3 }}</p>
                    </td>
                </tr>
            </table>

            <h2 style="padding-bottom: 8px;">Required Details</h2>
            <table style="margin-bottom: 24px;">
                <tr>
                    <td class="width-half" style="padding-right: 8px; padding-bottom: 8px;">
                        <table>
                            <tr>
                                <td style="width: 24px;">
                                    <div class="checkbox"></div>
                                </td>
                                <td>
                                    <p>Invoice to and delivery to information shown separately on the invoice with the same details as shown above.</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td class="width-half" style="padding-right: 8px; padding-bottom: 8px">
                        <table>
                            <tr>
                                <td style="width: 24px;">
                                    <div class="checkbox"></div>
                                </td>
                                <td>
                                    <p>Your dealer bank account details with account name, BSB number and account number.</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding-right: 8px; padding-bottom: 8px;">
                        <table>
                            <tr>
                                <td style="width: 24px;">
                                    <div class="checkbox"></div>
                                </td>
                                <td>
                                    <p>Vehicle make, model and year</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td style="padding-right: 8px; padding-bottom: 8px;">
                        <table>
                            <tr>
                                <td style="width: 24px;">
                                    <div class="checkbox"></div>
                                </td>
                                <td>
                                    <p>Vehicle identifiers e.g. VIN, serial number, engine number</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding-right: 8px; padding-bottom: 8px;">
                        <table>
                            <tr>
                                <td style="width: 24px;">
                                    <div class="checkbox"></div>
                                </td>
                                <td>
                                    <p>Colour</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td style="padding-right: 8px; padding-bottom: 8px;">
                        <table>
                            <tr>
                                <td style="width: 24px;">
                                    <div class="checkbox"></div>
                                </td>
                                <td>
                                    <p>Odometer reading</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding-right: 8px; padding-bottom: 8px;">
                        <table>
                            <tr>
                                <td style="width: 24px;">
                                    <div class="checkbox"></div>
                                </td>
                                <td>
                                    <p>Your dealer licence number</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td style="padding-right: 8px; padding-bottom: 8px;">
                        <table>
                            <tr>
                                <td style="width: 24px;">
                                    <div class="checkbox"></div>
                                </td>
                                <td>
                                    <p>Build date/month and compliance date/month</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding-right: 8px; padding-bottom: 8px;">
                        <table>
                            <tr>
                                <td style="width: 24px;">
                                    <div class="checkbox"></div>
                                </td>
                                <td>
                                    <p class="margin-bottom: 0px">Registration number and expiry</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td style="padding-right: 8px; padding-bottom: 8px;">
                        <table>
                            <tr>
                                <td style="width: 24px;">
                                    <div class="checkbox"></div>
                                </td>
                                <td>
                                    <p>Condition as new, used, or demo</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td style="padding-right: 8px; padding-bottom: 8px;">
                        <table>
                            <tr>
                                <td style="width: 24px;">
                                    <div class="checkbox"></div>
                                </td>
                                <td>
                                    <p>Trade-in details (if applicable)</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td style="padding-right: 8px; padding-bottom: 8px;">
                        <table>
                            <tr>
                                <td style="width: 24px;">
                                    <div class="checkbox"></div>
                                </td>
                                <td>
                                    <p>Purchase price, deposit, and GST shown separately</p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>

            <p style="padding-bottom: 24px;">Thank you for your assistance, should you have any questions please don't hesitate to contact me.</p>
            <p style="padding-bottom: 2px;">Kind Regards,</p>
            <p style="padding-bottom: 24px; font-weight: bold;">{{ $brokerName }}</p>
            <p style="padding-bottom: 2px;">{{ $brokerEmail }}</p>
            <p>{{ $brokerMobile }}</p>
        </div>
    </body>
</html>
