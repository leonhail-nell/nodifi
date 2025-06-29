<table class="tbl-fancy">
    <tr>
        <td colspan="2" class="box light-gray">
            <div class="inner">
                <h5>All Expenses</h5>
                <table class="tbl-basic">
                    <tr>
                        <td class="text-gray" style="width: 85%">
                            Type
                        </td>
                        <td class="text-gray" style="width: 15%">
                            Amount
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Monthly Household Living Expenses
                        </td>
                        <td>
                            {{ $totalLivingExpenses->toDollars() }}
                        </td>
                    </tr>
                    @foreach($allExpenses as $expense)
                        <tr>
                            <td>
                                {{ $expense->expense_kind?->label }}
                            </td>
                            <td>
                                {{ $expense->monthly_amount->toDollars() }}
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td>
                            <strong>Total</strong>
                        </td>
                        <td>
                            <strong>{{ $total->toDollars() }}</strong>
                        </td>
                    </tr>
                </table>
            </div>
        </td>
    </tr>
</table>
