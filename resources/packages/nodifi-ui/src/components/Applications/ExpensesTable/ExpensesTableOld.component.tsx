import { StyledTableRow } from '@/components';
import { Table, TableBody, TableCell, TableHead } from '@mui/material';

interface ExpensesTableProps {
  data: App.Enablement.Data.Responses.Expenses.GeneralExpenseData;
}

const ExpenseContentRow = ({ title, value }: { title: string; value: string }) => {
  return (
    <StyledTableRow noCursor noHover>
      <TableCell>{title}</TableCell>
      <TableCell align={'right'}>{value}</TableCell>
    </StyledTableRow>
  );
};

export const ExpensesTableOld = ({ data }: ExpensesTableProps) => {
  const { utilityExpenses, insuranceExpenses, educationExpenses, vehicleExpenses, otherLivingExpenses } = data;

  return (
    <Table>
      <TableHead>
        <StyledTableRow noCursor>
          <TableCell>Type</TableCell>
          <TableCell align={'right'}>Monthly Total</TableCell>
        </StyledTableRow>
      </TableHead>
      <TableBody>
        <ExpenseContentRow title={'Food & Clothing'} value={otherLivingExpenses.groceriesFoodAndAlcohol.currency} />

        <ExpenseContentRow title={'Transport'} value={vehicleExpenses.motorVehicleMaintenance.currency} />

        <ExpenseContentRow title={'Utilities & Rates'} value={utilityExpenses.electricity.currency} />

        <ExpenseContentRow title={'Lifestyle'} value={otherLivingExpenses.recreationAndEntertainment.currency} />

        <ExpenseContentRow title={'TV & Communications'} value={utilityExpenses.phoneAndInternet.currency} />

        <ExpenseContentRow title={'Child Care Fees'} value={educationExpenses.earlyChildhoodEducation.currency} />

        <ExpenseContentRow title={'Family Maintenance'} value={otherLivingExpenses.familyMaintenance.currency} />

        <ExpenseContentRow title={'Insurance'} value={insuranceExpenses.homeAndContentsInsurance.currency} />

        <ExpenseContentRow title={'Education'} value={educationExpenses.publicSchooling.currency} />

        <ExpenseContentRow title={'Other Living Expenses'} value={otherLivingExpenses.otherGeneralLiving.currency} />
      </TableBody>
    </Table>
  );
};
