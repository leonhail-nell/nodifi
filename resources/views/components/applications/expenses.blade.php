<div class="avoid-break">
    <div class="mb-3">
        <h3 class="mt-0 mb-0">General Household Expenses</h3>

        <table class="table mt-3">
            <tr>
                <th style="width:25%">Type</th>
                <th style="width:22%" class="text-right">Monthly Payment</th>
            </tr>

            @foreach($accommodationExpenses as $expense)
                <tr>
                    <td>{{ $expense->kind?->name }}</td>
                    <td class="text-right">{{ $expense->monthly_amount->toDollars() }}</td>
                </tr>
            @endforeach

            <tr>
                <td>Food & Clothing</td>
                <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::GroceriesFoodAndAlcohol)?->monthly_amount)->toDollars() }}</td>
            </tr>

            <tr>
                <td>Transport</td>
                <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::MotorVehicleMaintenance)?->monthly_amount)->toDollars() }}</td>
            </tr>

            <tr>
                <td>Utilities & Rates</td>
                <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::Electricity)?->monthly_amount)->toDollars() }}</td>
            </tr>

            <tr>
                <td>Lifestyle</td>
                <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::RecreationAndEntertainment)?->monthly_amount)->toDollars() }}</td>
            </tr>

            <tr>
                <td>TV & Communications</td>
                <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::PhoneAndInternet)?->monthly_amount)->toDollars() }}</td>
            </tr>

            <tr>
                <td>Child Care Fees</td>
                <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::EarlyChildhoodEducation)?->monthly_amount)->toDollars() }}</td>
            </tr>

            <tr>
                <td>Family Maintenance</td>
                <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::FamilyMaintenance)?->monthly_amount)->toDollars() }}</td>
            </tr>

            <tr>
                <td>Insurance</td>
                <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::HomeAndContentsInsurance)?->monthly_amount)->toDollars() }}</td>
            </tr>

            <tr>
                <td>Education</td>
                <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::PublicSchooling)?->monthly_amount)->toDollars() }}</td>
            </tr>

            <tr>
                <td>Other Living Expenses</td>
                <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::OtherGeneralLiving)?->monthly_amount)->toDollars() }}</td>
            </tr>

            <tr>
                <td class="strong">Total</td>
                <td class="strong text-right">
                    {{
                        \App\Nodifi\Money\Money::make($livingExpense?->monthly_amount)
                            ->add(...$accommodationExpenses->map->monthly_amount)
                            ->toDollars()
                    }}
                </th>
            </tr>
        </table>
    </div>
</div>
