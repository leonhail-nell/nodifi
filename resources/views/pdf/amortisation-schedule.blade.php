<!DOCTYPE html>
<html lang=en>
    <head>
        <title>Amortisation Schedule</title>

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.48.0/apexcharts.min.css" />
        <link href="{{ url('assets/css/pdf.css') }}" rel="stylesheet">
        <link href="{{ url('assets/fonts/inter/inter.css') }}" rel="stylesheet">
    </head>
    <body>
        <x-header title="Amortisation Schedule" :logo="$logoPath" />
        
        <x-calculators.amortisation-schedule-summary :application="$application" :calculator="$calculator" />

        <br/>

        <x-calculators.amortisation-schedule-table :calculator="$calculator" />

        <div class="row">
            <div class="col-12 strong text-muted">Disclaimer:</div>
            <div class="col-12 text-muted">Although care has been taken when creating this calculator we do not encourage you to rely on it’s 
                accuracy for the basis of any advice from the data presented. Please refer to the loan and repayment details provided by the 
                lender for accurate data.
            </div>
        </div>
    </body>
</html>
