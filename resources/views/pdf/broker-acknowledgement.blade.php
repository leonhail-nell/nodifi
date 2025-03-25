<!DOCTYPE html>
<html lang=en>
    <head>
        <title>{{ $title }}</title>

        <link href="{{ url('assets/css/pdf.css') }}" rel="stylesheet">
        <link href="{{ url('assets/fonts/inter/inter.css') }}" rel="stylesheet">

        <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.48.0/apexcharts.min.js"></script>
        <script src="{{ url('assets/js/ApexTree.min.js') }}"></script>
    </head>
    <body>
        <x-header title="Broker Acknowledgement" :logo="$logoPath" />

        <div class="row text-left text-lg" style="margin-top: 4em">
            <div class="col-6">
                <table>
                    <tbody>
                        <tr>
                            <th><strong>To:</strong></th>
                            <td>{{ $toLender }}</td>
                        </tr>
                        <tr>
                            <th><strong>Re:</strong></th>
                            <td>Specific Security Agreement (SSA)</td>
                        </tr>
                        @if($borrower)
                        <tr>
                            <th><strong>Borrower:</strong></th>
                            <td>{{ $borrower }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th><strong>Client:</strong></th>
                            <td>{{ $applicantName }}</td>
                        </tr>
                        <tr>
                            <th><strong>Broker:</strong></th>
                            <td>{{ $brokerName }}</td>
                        </tr>
                        <tr>
                            <th><strong>Goods:</strong></th>
                            <td>{{ $descriptionOfGoods }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row" style="margin-top: 4em">
            <div class="col-12">
                <p class="text-lg">
                    In connection with the above proposed transaction, I, the undersigned customer acknowledge that
                    our consultant has been engaged by me and is not your agent in any way and is not authorised to
                    make any representation on your behalf.
                </p>

                <br/>

                <p class="text-lg">
                    I acknowledge that if the transaction is accepted by you, a payment will be made by you to our
                    consultant that this payment will include any amount in respect of commission, and I assent to
                    this payment by you and understand that the rent in the above transaction is calculated to include
                    reimbursement to you of that payment. It is also recognised that the consultant may have provided
                    a payment to a third party for the referral.
                </p>
            </div>
        </div>

        <div class="row text-lg" style="margin-top: 8em">
            <div class="col-5" style="border-bottom: 1px solid #CCCCCC; ">
                Client 
                <p style="width: 100%; height: 100%; color: white">
                  <div style="font-size: 36px; line-height: 36px; color: white;">[[s|1]]</div>
                </p>
            </div>
            <div class="col-2"></div>
            <div class="col-5" style="border-bottom: 1px solid #CCCCCC;">
                Date 
                <p style="width: 100%; height: 100%; color: white">
                <div style="font-size: 18px; color: white; width: 100%; height: 30px">[[d|1]]</div>
              </p>
            </div>
        </div>
    </body>
</html>
