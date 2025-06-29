<table class="mb-0 mt-0 avoid-break " style="width:100%">
  <tr>
    <td style="width:50%; vertical-align: top; padding-right: 10px">
      <table class="table mb-0 mt-0">
        <tr>
          <th style="width:25%">Type</th>
          <th style="width:22%" class="text-right">Monthly Total</th>
        </tr>
        <!-- Property Expenses -->
        <tr>
          <td colspan="2" class="strong">Property Expenses</td>
        </tr>
        <tr>
          <td>Owner Occupied Property Maintenance</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::OwnerOccupiedPropertyMaintenance)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Owner Occupied Council Rates</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::OwnerOccupiedCouncilRates)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Investment Property Maintenance</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::InvestmentPropertyMaintenance)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Investment Property Council Rates</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::InvestmentPropertyCouncilRates)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Body Corporate, Strata, Land Tax</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::BodyCorporateStrataLandTax)?->monthly_amount)->toDollars() }}</td>
        </tr>

        <!-- Utilities & Communications -->
        <tr>
          <td colspan="2" class="strong">Utilities & Communications</td>
        </tr>
        <tr>
          <td>Electricity</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::Electricity)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Gas</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::Gas)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Water</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::Water)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Phone and Internet</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::PhoneAndInternet)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Pay TV and Streaming Services</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::PayTvAndStreamingServices)?->monthly_amount)->toDollars() }}</td>
        </tr>

        <!-- Insurances -->
        <tr>
          <td colspan="2" class="strong">Insurances</td>
        </tr>
        <tr>
          <td>Home & Contents Insurance</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::HomeAndContentsInsurance)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Motor Vehicle Insurance</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::MotorVehicleInsurance)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Other Vehicle Insurance</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::OtherVehicleInsurance)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Health Insurance</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::HealthInsurance)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Sickness, Accident, Income, Life Insurance</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::SicknessAccidentIncomeLifeInsurance)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Other Insurance</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::OtherInsurance)?->monthly_amount)->toDollars() }}</td>
        </tr>

        <!-- Education -->
        <tr>
          <td colspan="2" class="strong">Education</td>
        </tr>
        <tr>
          <td>Early Childhood Education</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::EarlyChildhoodEducation)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Public Schooling</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::PublicSchooling)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Private Schooling</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::PrivateSchooling)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Higher Education and Courses</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::HigherEducationAndCourses)?->monthly_amount)->toDollars() }}</td>
        </tr>
      </table>
    </td>
    <td style="width:50%; vertical-align: top; padding-left: 10px">
      <table class="table mb-0 mt-0">
        <tr>
          <th style="width:25%">Type</th>
          <th style="width:22%" class="text-right">Monthly Total</th>
        </tr>

        <!-- Vehicle Running Costs -->
        <tr>
          <td colspan="2" class="strong">Vehicle Running Costs</td>
        </tr>
        <tr>
          <td>Motor Vehicle Registration</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::MotorVehicleRegistration)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Motor Vehicle Maintenance</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::MotorVehicleMaintenance)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Motor Vehicle Fuel</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::MotorVehicleFuel)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Other Vehicle Registration</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::OtherVehicleRegistration)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Other Vehicle Maintenance</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::OtherVehicleMaintenance)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Other Vehicle Fuel</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::OtherVehicleFuel)?->monthly_amount)->toDollars() }}</td>
        </tr>

        <!-- Other General Living -->
        <tr>
          <td colspan="2" class="strong">Other General Living</td>
        </tr>
        <tr>
          <td>Groceries, Food and Alcohol</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::GroceriesFoodAndAlcohol)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Clothing and Personal Care</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::ClothingAndPersonalCare)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Medical and Health</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::MedicalAndHealth)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Recreation and Entertainment</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::RecreationAndEntertainment)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Holidays and Travel</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::HolidaysAndTravel)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Gambling</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::Gambling)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Public Transport and Parking</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::PublicTransportAndParking)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Pet Care</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::PetCare)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Family Maintenance</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::FamilyMaintenance)?->monthly_amount)->toDollars() }}</td>
        </tr>
        <tr>
          <td>Other General Living</td>
          <td class="text-right">{{ \App\Nodifi\Money\Money::make($livingExpenses?->first->isType(\App\Enums\LivingExpenseType::OtherGeneralLiving)?->monthly_amount)->toDollars() }}</td>
        </tr>
        @if($accommodationExpenses->isNotEmpty())
            <tr>
              <td colspan="2" class="strong">Accommodation</td>
            </tr>
          @foreach($accommodationExpenses as $expense)
            <tr>
                <td>{{ $expense->kind?->name ?: 'Unnamed Expense' }}</td>
                <td class="text-right">{{ $expense->monthly_amount->toDollars() }}</td>
            </tr>
          @endforeach
        @endif
        <tr>
          <td class="strong">Total</td>
          <td class="strong text-right">
            {{
              \App\Nodifi\Money\Money::make($livingExpense?->monthly_amount)
                ->add(...$accommodationExpenses->map->monthly_amount)
                ->toDollars()
            }}
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
