<table class="tbl-fancy">
    <tr>
        <td colspan="2" class="box light-gray">
            <div class="inner">
                <h5>Monthly Household Living Expenses</h5>
                <table class="tbl-basic">
                    <tr class="box light-gray">
                        <td class="box light-gray left" style="border: none!Important;">
                            <div class="inner">
                                <table class="tbl-basic">
                                    <tr>
                                        <td class="text-gray" style="width: 75%">
                                            Type
                                        </td>
                                        <td class="text-gray" style="width: 25%">
                                            Amount
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <strong>Property Expenses</strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Owner Occupied Property Maintenance
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::OwnerOccupiedPropertyMaintenance)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Owner Occupied Council Rates
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::OwnerOccupiedCouncilRates)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Investment Property Maintenance
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::InvestmentPropertyMaintenance)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Investment Property Council Rates
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::InvestmentPropertyCouncilRates)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Body Corporate, Strata, Land Tax
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::BodyCorporateStrataLandTax)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <strong>Utilities & Communications</strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Electricity
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::Electricity)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Gas
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::Gas)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Water
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::Water)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Phone and Internet
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::PhoneAndInternet)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Pay TV and Streaming Services
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::PayTvAndStreamingServices)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <strong>Insurances</strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Home & Contents Insurance
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::HomeAndContentsInsurance)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Motor Vehicle Insurance
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::MotorVehicleInsurance)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Other Vehicle Insurance
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::OtherVehicleInsurance)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Health Insurance
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::HealthInsurance)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Sickness, Accident, Income, Life Insurance
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::SicknessAccidentIncomeLifeInsurance)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Other Insurance
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::OtherInsurance)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <strong>Education</strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Early Childhood Education
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::EarlyChildhoodEducation)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Public Schooling
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::PublicSchooling)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Private Schooling
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::PrivateSchooling)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Higher Education and Courses
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::HigherEducationAndCourses)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </td>
                        <td class="box light-gray right" style="border: none!Important;">
                            <div class="inner">
                                <table class="tbl-basic">
                                    <tr>
                                        <td class="text-gray" style="width: 75%">
                                            Type
                                        </td>
                                        <td class="text-gray" style="width: 25%">
                                            Amount
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <strong>Vehicle Running Costs</strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Motor Vehicle Registration
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::MotorVehicleRegistration)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Motor Vehicle Maintenance
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::MotorVehicleMaintenance)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Motor Vehicle Fuel
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::MotorVehicleFuel)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Other Vehicle Registration
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::OtherVehicleRegistration)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Other Vehicle Maintenance
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::OtherVehicleMaintenance)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Other Vehicle Fuel
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::OtherVehicleFuel)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <strong>Other General Living</strong>
                                        </td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Groceries, Food and Alcohol
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::GroceriesFoodAndAlcohol)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Clothing and Personal Care
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::ClothingAndPersonalCare)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Medical and Health
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::MedicalAndHealth)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Recreation and Entertainment
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::RecreationAndEntertainment)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Holidays and Travel
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::HolidaysAndTravel)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Gambling
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::Gambling)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Public Transport and Parking
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::PublicTransportAndParking)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Pet Care
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::PetCare)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Family Maintenance
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::FamilyMaintenance)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Other General Living
                                        </td>
                                        <td>
                                            {{ $livingExpenses->first->isType(\App\Enums\LivingExpenseType::OtherGeneralLiving)?->monthly_amount->toDollars() }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <strong>Monthly total</strong>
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
            </div>
        </td>
    </tr>
</table>
