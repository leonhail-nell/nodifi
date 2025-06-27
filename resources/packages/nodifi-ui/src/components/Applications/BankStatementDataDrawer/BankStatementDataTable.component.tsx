import { Table, TableBody, TableCell, TableContainer, TableFooter, TableHead } from '@mui/material';
import { StyledTableRow } from '../../../components';
import { ExpensesSchemaType } from '../../../schemas';
import { formatCurrency } from '../../../utils';
import { BankStatementDataEducationSection } from './BankStatementDataEducationSection.component';
import { BankStatementDataInsurancesSection } from './BankStatementDataInsurancesSection.component';
import { BankStatementDataOtherGeneralLivingSection } from './BankStatementDataOtherGeneralLivingSection.component';
import { BankStatementDataPropertyExpensesSection } from './BankStatementDataPropertyExpensesSection.component';
import { BankStatementDataUtilitiesAndCommunicationsSection } from './BankStatementDataUtilitiesAndCommunicationsSection.component';
import { BankStatementDataVehicleRunningCostsSection } from './BankStatementDataVehicleRunningCostsSection.component';

type BankStatementDataTableProps = {
  monthlyLivingExpensesData?: ExpensesSchemaType;
  bankStatementLivingExpenses?: App.BankStatements.Data.Responses.MappedLivingExpenseData;
};

export const BankStatementDataTable = ({
  monthlyLivingExpensesData,
  bankStatementLivingExpenses,
}: BankStatementDataTableProps) => {
  return (
    <TableContainer>
      {monthlyLivingExpensesData && (
        <Table>
          <TableHead>
            <StyledTableRow noCursor noHover>
              <TableCell colSpan={2}>Total</TableCell>
              <TableCell align={'right'}>{formatCurrency(monthlyLivingExpensesData?.total, 0)}</TableCell>
            </StyledTableRow>
            <StyledTableRow noCursor noHover>
              <TableCell colSpan={2}>Type</TableCell>
              <TableCell align={'right'}>Monthly Total</TableCell>
            </StyledTableRow>
          </TableHead>
          <TableBody>
            <BankStatementDataPropertyExpensesSection
              data={monthlyLivingExpensesData.propertyExpenses}
              bankStatementLivingExpenses={bankStatementLivingExpenses}
            />
            <BankStatementDataUtilitiesAndCommunicationsSection
              data={monthlyLivingExpensesData.utilitiesAndCommunications}
              bankStatementLivingExpenses={bankStatementLivingExpenses}
            />
            <BankStatementDataInsurancesSection
              data={monthlyLivingExpensesData.insurances}
              bankStatementLivingExpenses={bankStatementLivingExpenses}
            />
            <BankStatementDataEducationSection
              data={monthlyLivingExpensesData.education}
              bankStatementLivingExpenses={bankStatementLivingExpenses}
            />
            <BankStatementDataVehicleRunningCostsSection
              data={monthlyLivingExpensesData.vehicleRunningCosts}
              bankStatementLivingExpenses={bankStatementLivingExpenses}
            />
            <BankStatementDataOtherGeneralLivingSection
              data={monthlyLivingExpensesData.otherGeneralLiving}
              bankStatementLivingExpenses={bankStatementLivingExpenses}
            />
          </TableBody>
          <TableFooter>
            <StyledTableRow noCursor noHover>
              <TableCell colSpan={2}>Total</TableCell>
              <TableCell align={'right'}>{formatCurrency(monthlyLivingExpensesData?.total, 0)}</TableCell>
            </StyledTableRow>
          </TableFooter>
        </Table>
      )}
    </TableContainer>
  );
};
