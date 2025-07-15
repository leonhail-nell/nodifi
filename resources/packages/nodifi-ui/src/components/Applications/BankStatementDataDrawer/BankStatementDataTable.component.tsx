import { Table, TableBody, TableCell, TableContainer, TableFooter, TableHead } from '@mui/material';
import currency from 'currency.js';
import { useMemo } from 'react';
import { useFormContext, useWatch } from 'react-hook-form';
import { StyledTableRow } from '../../../components';
import { BankStatementDataLivingExpensesSchemaType, ExpensesSchemaType } from '../../../schemas';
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
  const { control } = useFormContext<BankStatementDataLivingExpensesSchemaType>();

  const values = useWatch({
    control,
    name: [
      'propertyExpenses',
      'utilitiesAndCommunications',
      'insurances',
      'education',
      'vehicleRunningCosts',
      'otherGeneralLiving',
    ],
  });

  const totalExpenses = useMemo(() => {
    return formatCurrency(
      values.reduce(
        (acc, curr) =>
          acc.add(
            currency(
              Object.values(curr).reduce((acc, curr) => {
                return acc.add(currency(curr));
              }, currency(0))
            )
          ),
        currency(0, { precision: 0 })
      )
    );
  }, [values]);

  return (
    <TableContainer>
      {monthlyLivingExpensesData && (
        <Table>
          <TableHead>
            <StyledTableRow noCursor noHover>
              <TableCell colSpan={2}>Total</TableCell>
              <TableCell align={'right'}>{formatCurrency(totalExpenses, 0)}</TableCell>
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
