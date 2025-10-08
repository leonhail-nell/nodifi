import { TableCell, Typography } from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { StyledTableRow } from '../..';
import { BankStatementDataLivingExpensesSchemaType } from '../../../schemas';
import { totalExpenses } from '../../../utils';
import { BankStatementDataTableRow } from './BankStatementDataTableRow.component';

type BankStatementDataPropertyExpensesSectionProps = {
  data: BankStatementDataLivingExpensesSchemaType['propertyExpenses'];
  bankStatementLivingExpenses?: App.BankStatements.Data.Responses.MappedLivingExpenseData;
};

export const BankStatementDataPropertyExpensesSection = ({ data }: BankStatementDataPropertyExpensesSectionProps) => {
  const { control, watch } = useFormContext<BankStatementDataLivingExpensesSchemaType>();

  const propertyExpensesValues = watch([
    'propertyExpenses.ownerOccupiedPropertyMaintenance',
    'propertyExpenses.ownerOccupiedCouncilRates',
    'propertyExpenses.investmentPropertyMaintenance',
    'propertyExpenses.investmentPropertyCouncilRates',
    'propertyExpenses.bodyCorporateStrataLandTax',
  ]);

  const propertyExpensesTotal = useMemo(() => totalExpenses(propertyExpensesValues), [propertyExpensesValues]);

  return (
    <>
      <StyledTableRow noCursor noHover>
        <TableCell colSpan={2}>
          <Typography variant={'body2'}>Property Expenses</Typography>
        </TableCell>
        <TableCell sx={{ pr: 3 }} align={'right'}>
          {formatCurrency(propertyExpensesTotal, 0)}
        </TableCell>
      </StyledTableRow>
      <BankStatementDataTableRow
        title={'Owner Occupied Property Maintenance'}
        control={control}
        name={'propertyExpenses.ownerOccupiedPropertyMaintenance'}
        toggleName={'propertyExpenses.ownerOccupiedPropertyMaintenanceToggle'}
        currentValue={data.ownerOccupiedPropertyMaintenance}
      />
      <BankStatementDataTableRow
        title={'Owner Occupied Council Rates'}
        control={control}
        name={'propertyExpenses.ownerOccupiedCouncilRates'}
        toggleName={'propertyExpenses.ownerOccupiedCouncilRatesToggle'}
        currentValue={data.ownerOccupiedCouncilRates}
      />
      <BankStatementDataTableRow
        title={'Investment Property Maintenance'}
        control={control}
        name={'propertyExpenses.investmentPropertyMaintenance'}
        toggleName={'propertyExpenses.investmentPropertyMaintenanceToggle'}
        currentValue={data.investmentPropertyMaintenance}
      />
      <BankStatementDataTableRow
        title={'Investment Property Council Rates'}
        control={control}
        name={'propertyExpenses.investmentPropertyCouncilRates'}
        toggleName={'propertyExpenses.investmentPropertyCouncilRatesToggle'}
        currentValue={data.investmentPropertyCouncilRates}
      />
      <BankStatementDataTableRow
        title={'Body Corporate, Strata, Land Tax'}
        control={control}
        name={'propertyExpenses.bodyCorporateStrataLandTax'}
        toggleName={'propertyExpenses.bodyCorporateStrataLandTaxToggle'}
        currentValue={data.bodyCorporateStrataLandTax}
      />
    </>
  );
};
