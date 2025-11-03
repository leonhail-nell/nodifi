import { Divider, Stack } from '@mui/material';
import { totalExpenses } from '@nodifi/utils';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../../schemas';
import { ExpenseHeading } from './ExpenseHeading.component';
import { ExpenseItem } from './ExpenseItem.component';
import { ExpensesProps } from './MonthlyLivingExpenses.component';

export const PropertyExpenses = ({ headerTotal, footerTotal, displayableExpenses, ...rest }: ExpensesProps) => {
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

      {displayableExpenses?.ownerOccupiedExpenses && (
        <Stack divider={<Divider />}>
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
        </Stack>
      )}

      {displayableExpenses?.investmentPropertyExpenses && (
        <Stack divider={<Divider />}>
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
        </Stack>
      )}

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
