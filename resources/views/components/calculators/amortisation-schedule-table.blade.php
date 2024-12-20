<!-- START amortisation-schedule-table -->
<table class="table table-sm table-border-medium">
    <thead>
        <tr>
            <th>#</th>
            <th>Date</th>
            <th class="text-right">Payment</th>
            <th class="text-right">Principal</th>
            <th class="text-right">Interest</th>
            <th class="text-right">Remaining Principal</th>
            <th class="text-right">Balance Inc Interest</th>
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
                    <td class="text-right">{{ $scheduledPayment->interest }}</td>
                    <td class="text-right">{{ $scheduledPayment->remainingPrincipal }}</td>
                    <td class="text-right">{{ $scheduledPayment->runningBalance }}</td>
                </tr>
            @endforeach
            @if ($showFiscalTotalRow)
                <tr>
                    <td colspan="2" class="strong">{{ $schedule->fiscalPeriod }}</td>
                    <td class="strong text-right">{{ $schedule->totalPayments }}</td>
                    <td colspan="2" class="strong text-right">{{ $schedule->totalInterest }}</td>
                    <td colspan="2"></td>
                </tr>
            @endif
        @endforeach
        <tr>
            <td colspan="2" class="strong">Total</td>
            <td class="strong text-right">{{ $totalAmountPayable }}</td>
            <td colspan="2" class="strong text-right">{{ $totalInterest }}</td>
            <td colspan="2"></td>
        </tr>
    </tbody>
</table>
<!-- END amortisation-schedule-table -->
