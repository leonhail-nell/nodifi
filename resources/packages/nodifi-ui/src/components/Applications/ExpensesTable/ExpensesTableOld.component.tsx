import { Table, TableBody, TableCell, TableHead } from '@mui/material';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

interface ExpensesTableProps {
  generalExpenses?: App.Enablement.Data.Responses.Expenses.GeneralExpenseData;
}

const ExpenseContentRow = ({ title, value }: { title?: string; value?: string }) => {
  return (
    <StyledTableRow noCursor noHover>
      <TableCell>{title}</TableCell>
      <TableCell align={'right'}>{value}</TableCell>
    </StyledTableRow>
  );
};

export const ExpensesTableOld = ({ generalExpenses }: ExpensesTableProps) => {
  return (
    <Table>
      <TableHead>
        <StyledTableRow noCursor>
          <TableCell>Type</TableCell>
          <TableCell align={'right'}>Monthly Total</TableCell>
        </StyledTableRow>
      </TableHead>
      <TableBody>
        <ExpenseContentRow
          title={'Rent / Board'}
          value={generalExpenses?.accommodationExpenses.totalExpenses.currency}
        />
        <ExpenseContentRow
          title={'Food & Clothing'}
          value={generalExpenses?.otherLivingExpenses.groceriesFoodAndAlcohol.currency}
        />

        <ExpenseContentRow
          title={'Transport'}
          value={generalExpenses?.vehicleExpenses.motorVehicleMaintenance.currency}
        />

        <ExpenseContentRow title={'Utilities & Rates'} value={generalExpenses?.utilityExpenses.electricity.currency} />

        <ExpenseContentRow
          title={'Lifestyle'}
          value={generalExpenses?.otherLivingExpenses.recreationAndEntertainment.currency}
        />

        <ExpenseContentRow
          title={'TV & Communications'}
          value={generalExpenses?.utilityExpenses.phoneAndInternet.currency}
        />

        <ExpenseContentRow
          title={'Child Care Fees'}
          value={generalExpenses?.educationExpenses.earlyChildhoodEducation.currency}
        />

        <ExpenseContentRow
          title={'Family Maintenance'}
          value={generalExpenses?.otherLivingExpenses.familyMaintenance.currency}
        />

        <ExpenseContentRow
          title={'Insurance'}
          value={generalExpenses?.insuranceExpenses.homeAndContentsInsurance.currency}
        />

        <ExpenseContentRow title={'Education'} value={generalExpenses?.educationExpenses.publicSchooling.currency} />

        <ExpenseContentRow
          title={'Other Living Expenses'}
          value={generalExpenses?.otherLivingExpenses.otherGeneralLiving.currency}
        />
      </TableBody>
    </Table>
  );
};
