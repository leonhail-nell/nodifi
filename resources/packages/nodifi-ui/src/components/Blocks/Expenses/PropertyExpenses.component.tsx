import { Divider, Stack } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../../schemas';
import { totalExpenses } from '../../../utils';
import { ExpenseHeading } from './ExpenseHeading.component';
import { ExpenseItem } from './ExpenseItem.component';
import { ExpensesProps } from './MonthlyLivingExpenses.component';

export const PropertyExpenses = ({ headerTotal, footerTotal, ...rest }: ExpensesProps) => {
  const { getValues, watch, control } = useFormContext<ExpensesSchemaType>();

  const expenseValues = watch([
    'propertyExpenses.ownerOccupiedPropertyMaintenance',
    'propertyExpenses.ownerOccupiedCouncilRates',
    'propertyExpenses.investmentPropertyMaintenance',
    'propertyExpenses.investmentPropertyCouncilRates',
    'propertyExpenses.bodyCorporateStrataLandTax',
  ]);

  const total = useMemo(() => totalExpenses(expenseValues), [expenseValues]);

  return (
    <Stack divider={<Divider />}>
      {headerTotal && <ExpenseHeading title={'Property Expenses'} value={total} />}

      <ExpenseItem
        control={control}
        title={'Owner Occupied Property Maintenance'}
        name={'propertyExpenses.ownerOccupiedPropertyMaintenance'}
        value={getValues('propertyExpenses.ownerOccupiedPropertyMaintenance')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Owner Occupied Council Rates'}
        name={'propertyExpenses.ownerOccupiedCouncilRates'}
        value={getValues('propertyExpenses.ownerOccupiedCouncilRates')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Investment Property Maintenance'}
        name={'propertyExpenses.investmentPropertyMaintenance'}
        value={getValues('propertyExpenses.investmentPropertyMaintenance')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Investment Property Council Rates'}
        name={'propertyExpenses.investmentPropertyCouncilRates'}
        value={getValues('propertyExpenses.investmentPropertyCouncilRates')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Body Corporate, Strata, Land Tax'}
        name={'propertyExpenses.bodyCorporateStrataLandTax'}
        value={getValues('propertyExpenses.bodyCorporateStrataLandTax')}
        {...rest}
      />

      {footerTotal && <ExpenseHeading title={'Total'} value={total} background />}
    </Stack>
  );
};
