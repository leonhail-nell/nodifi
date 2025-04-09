<!-- START amortisation-schedule-table -->
<table class="table table-sm table-border-medium">
    <thead>
        <tr>
            <th style="width:10%;">#</th>
            <th style="width:10%;">Date</th>
            <th style="width:16%;" class="text-right" >Payment</th>
            <th style="width:16%;" class="text-right" >Principal</th>
            <th style="width:16%;" class="text-right" >Interest</th>
            <th style="width:16%;" class="text-right" >Remaining Principal</th>
            <th style="width:16%;" class="text-right" >Balance Inc Interest</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($fiscalSchedule as $schedule)
            @foreach ($schedule->scheduledPaymentRows as $scheduledPayment)
                <tr>
                    <td>{{ $scheduledPayment->period }}</td>
                    <td>{{ $scheduledPayment->date }}</td>
                    <td class="text-right">{{ $scheduledPayment->amount }}</td>
                    <td class="text-right">{{ $scheduledPayment->principal }}</td>
                    <td class="text-right" >{{ $scheduledPayment->interest }}</td>
                    <td class="text-right" >{{ $scheduledPayment->remainingPrincipal }}</td>
                    <td class="text-right" >{{ $scheduledPayment->runningBalance }}</td>
                </tr>
            @endforeach
            @if ($showFiscalTotalRow)
                <tr>
                    <td class="strong" colspan="2">{{ $schedule->fiscalPeriod }}</td>
                    <td class="strong text-right">{{ $schedule->totalPayments }}</td>
                    <td class="strong text-right" colspan="2">{{ $schedule->totalInterest }}</td>
                    <td colspan="2"></td>
                </tr>
            @endif
        @endforeach
        <tr>
            <td class="strong" colspan="2">Total</td>
            <td class="strong text-right">{{ $totalAmountPayable }}</td>
            <td class="strong text-right" colspan="2">{{ $totalInterest }}</td>
            <td colspan="2"></td>
        </tr>
    </tbody>
</table>
<!-- END amortisation-schedule-table -->
