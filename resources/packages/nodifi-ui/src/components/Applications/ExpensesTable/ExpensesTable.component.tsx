import { Table, TableBody, TableCell, TableHead, Typography } from '@mui/material';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

interface ExpensesTableProps {
  data: App.Enablement.Data.Responses.Expenses.GeneralExpenseData;
}

const ExpenseHeaderRow = ({ title, value }: { title: string; value: string }) => {
  return (
    <StyledTableRow noCursor noHover>
      <TableCell>
        <Typography variant={'body2'}>{title}</Typography>
      </TableCell>
      <TableCell align={'right'}>{value}</TableCell>
    </StyledTableRow>
  );
};

const ExpenseContentRow = ({ title, value }: { title: string; value: string }) => {
  return (
    <StyledTableRow noCursor noHover>
      <TableCell sx={{ paddingLeft: 6 }}>{title}</TableCell>
      <TableCell align={'right'}>{value}</TableCell>
    </StyledTableRow>
  );
};

export const ExpensesTable = ({ data }: ExpensesTableProps) => {
  const {
    propertyExpenses,
    utilityExpenses,
    insuranceExpenses,
    educationExpenses,
    vehicleExpenses,
    otherLivingExpenses,
  } = data;

  return (
    <LayoutGrid breakPoints={{ xs: 12, lg: 6 }} columnSpacing={2}>
      <Table>
        <TableHead>
          <StyledTableRow noCursor>
            <TableCell>Type</TableCell>
            <TableCell align={'right'}>Monthly Total</TableCell>
          </StyledTableRow>
        </TableHead>
        <TableBody>
          <ExpenseHeaderRow title={'Property Expenses'} value={propertyExpenses.totalExpenses.currency} />

          <ExpenseContentRow
            title={'Owner Occupied Property Maintenance'}
            value={propertyExpenses.ownerOccupiedPropertyMaintenance.currency}
          />

          <ExpenseContentRow
            title={'Owner Occupied Council Rates'}
            value={propertyExpenses.ownerOccupiedCouncilRates.currency}
          />

          <ExpenseContentRow
            title={'Investment Property Maintenance'}
            value={propertyExpenses.investmentPropertyMaintenance.currency}
          />

          <ExpenseContentRow
            title={'Investment Property Council Rates'}
            value={propertyExpenses.investmentPropertyCouncilRates.currency}
          />

          <ExpenseContentRow
            title={'Body Corporate, Strata, Land Tax'}
            value={propertyExpenses.bodyCorporateStrataLandTax.currency}
          />

          <ExpenseHeaderRow title={'Utilities & Communications'} value={utilityExpenses.totalExpenses.currency} />

          <ExpenseContentRow title={'Electricity'} value={utilityExpenses.electricity.currency} />

          <ExpenseContentRow title={'Gas'} value={utilityExpenses.gas.currency} />

          <ExpenseContentRow title={'Water'} value={utilityExpenses.water.currency} />

          <ExpenseContentRow title={'Phone and Internet'} value={utilityExpenses.phoneAndInternet.currency} />

          <ExpenseContentRow
            title={'PayTV and Streaming Services'}
            value={utilityExpenses.payTvAndStreamingServices.currency}
          />

          <ExpenseHeaderRow title={'Insurances'} value={insuranceExpenses.totalExpenses.currency} />

          <ExpenseContentRow
            title={'Home & Contents Insurance'}
            value={insuranceExpenses.homeAndContentsInsurance.currency}
          />

          <ExpenseContentRow
            title={'Motor Vehicle Insurance'}
            value={insuranceExpenses.motorVehicleInsurance.currency}
          />

          <ExpenseContentRow
            title={'Other Vehicle Insurance'}
            value={insuranceExpenses.otherVehicleInsurance.currency}
          />

          <ExpenseContentRow title={'Health Insurance'} value={insuranceExpenses.healthInsurance.currency} />

          <ExpenseContentRow
            title={'Sickness, Accident, Income, Life Insurance'}
            value={insuranceExpenses.sicknessAccidentIncomeLifeInsurance.currency}
          />

          <ExpenseContentRow title={'Other Insurance'} value={insuranceExpenses.otherInsurance.currency} />

          <ExpenseHeaderRow title={'Education'} value={educationExpenses.totalExpenses.currency} />

          <ExpenseContentRow
            title={'Early Childhood Education'}
            value={educationExpenses.earlyChildhoodEducation.currency}
          />

          <ExpenseContentRow title={'Public Schooling'} value={educationExpenses.publicSchooling.currency} />

          <ExpenseContentRow title={'Private Schooling'} value={educationExpenses.privateSchooling.currency} />

          <ExpenseContentRow
            title={'Higher Education and Courses'}
            value={educationExpenses.higherEducationAndCourses.currency}
          />
        </TableBody>
      </Table>

      <Table>
        <TableHead sx={{ display: { xs: 'none', lg: 'table-header-group' } }}>
          <StyledTableRow noCursor>
            <TableCell>Type</TableCell>
            <TableCell align={'right'}>Monthly Total</TableCell>
          </StyledTableRow>
        </TableHead>
        <TableBody>
          <ExpenseHeaderRow title={'Vehicle Running Costs'} value={vehicleExpenses.totalExpenses.currency} />

          <ExpenseContentRow
            title={'Motor Vehicle Registration'}
            value={vehicleExpenses.motorVehicleRegistration.currency}
          />

          <ExpenseContentRow
            title={'Motor Vehicle Maintenance'}
            value={vehicleExpenses.motorVehicleMaintenance.currency}
          />

          <ExpenseContentRow title={'Motor Vehicle Fuel'} value={vehicleExpenses.motorVehicleFuel.currency} />

          <ExpenseContentRow
            title={'Other Vehicle Registration'}
            value={vehicleExpenses.otherVehicleRegistration.currency}
          />

          <ExpenseContentRow
            title={'Other Vehicle Maintenance'}
            value={vehicleExpenses.otherVehicleMaintenance.currency}
          />

          <ExpenseContentRow title={'Other Vehicle Fuel'} value={vehicleExpenses.otherVehicleFuel.currency} />

          <ExpenseHeaderRow title={'Other General Living'} value={otherLivingExpenses.totalExpenses.currency} />

          <ExpenseContentRow
            title={'Groceries, Food, and Alcohol'}
            value={otherLivingExpenses.groceriesFoodAndAlcohol.currency}
          />

          <ExpenseContentRow
            title={'Clothing and Personal Care'}
            value={otherLivingExpenses.clothingAndPersonalCare.currency}
          />

          <ExpenseContentRow title={'Medical and Health'} value={otherLivingExpenses.medicalAndHealth.currency} />

          <ExpenseContentRow
            title={'Recreation and Entertainment'}
            value={otherLivingExpenses.recreationAndEntertainment.currency}
          />

          <ExpenseContentRow title={'Holiday and Travel'} value={otherLivingExpenses.holidaysAndTravel.currency} />

          <ExpenseContentRow title={'Gambling'} value={otherLivingExpenses.gambling.currency} />

          <ExpenseContentRow
            title={'Public Transport and Parking'}
            value={otherLivingExpenses.publicTransportAndParking.currency}
          />

          <ExpenseContentRow title={'Pet Care'} value={otherLivingExpenses.petCare.currency} />

          <ExpenseContentRow title={'Family Maintenance'} value={otherLivingExpenses.familyMaintenance.currency} />

          <ExpenseContentRow title={'Other General Living'} value={otherLivingExpenses.otherGeneralLiving.currency} />
        </TableBody>
      </Table>
    </LayoutGrid>
  );
};
