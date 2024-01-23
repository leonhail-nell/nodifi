import { ExpenseHeading, ExpenseItem, ExpensesProps } from '@/components';
import { totalExpenses } from '@/utils';
import { Divider, Stack } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../Expenses.schema';

export const PropertyExpenses = ({ headerTotal, footerTotal, ...rest }: ExpensesProps) => {
  const { getValues, watch } = useFormContext<ExpensesSchemaType>();

  const expenseValues = watch([
    'propertyExpenses.ownerOccupiedPropertyMaintenance',
    'propertyExpenses.ownerOccupiedCouncilRates',
    'propertyExpenses.investmentPropertyMaintenance',
    'propertyExpenses.investmentPropertyCouncilRates',
    'propertyExpenses.corporateStrataAndLandTax',
  ]);

  const total = useMemo(() => totalExpenses(expenseValues), [expenseValues]);

  return (
    <Stack divider={<Divider />}>
      {headerTotal && <ExpenseHeading title={'Property Expenses'} value={total} />}

      <ExpenseItem
        title={'Owner Occupied Property Maintenance'}
        name={'propertyExpenses.ownerOccupiedPropertyMaintenance'}
        value={getValues('propertyExpenses.ownerOccupiedPropertyMaintenance')}
        {...rest}
      />

      <ExpenseItem
        title={'Owner Occupied Council Rates'}
        name={'propertyExpenses.ownerOccupiedCouncilRates'}
        value={getValues('propertyExpenses.ownerOccupiedCouncilRates')}
        {...rest}
      />

      <ExpenseItem
        title={'Investment Property Maintenance'}
        name={'propertyExpenses.investmentPropertyMaintenance'}
        value={getValues('propertyExpenses.investmentPropertyMaintenance')}
        {...rest}
      />

      <ExpenseItem
        title={'Investment Property Council Rates'}
        name={'propertyExpenses.investmentPropertyCouncilRates'}
        value={getValues('propertyExpenses.investmentPropertyCouncilRates')}
        {...rest}
      />

      <ExpenseItem
        title={'Corporate Strata and Land Tax'}
        name={'propertyExpenses.corporateStrataAndLandTax'}
        value={getValues('propertyExpenses.corporateStrataAndLandTax')}
        {...rest}
      />

      {footerTotal && <ExpenseHeading title={'Total'} value={total} background />}
    </Stack>
  );
};
