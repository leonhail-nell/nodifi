import { Divider, Stack } from '@mui/material';
import currency from 'currency.js';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { MonthlyLivingExpensesOldFormSchemaType } from '../../../schemas';
import { formatCurrency } from '../../../utils';
import { ExpenseHeading } from './ExpenseHeading.component';
import { ExpenseItem } from './ExpenseItem.component';

export const MonthlyLivingExpensesOld = ({ hideHeaderTotal = false }: { hideHeaderTotal?: boolean }) => {
  const methods = useFormContext<MonthlyLivingExpensesOldFormSchemaType>();
  const { watch, control, getValues } = methods;

  const values = watch([
    'foodAndClothing',
    'transport',
    'utilitiesAndRates',
    'lifestyle',
    'tvAndCommunication',
    'childCareFees',
    'familyMaintenance',
    'insurance',
    'education',
    'otherLivingExpenses',
  ]);

  // Adds all values from the form and returns a formatted currency string
  const totalExpenses = useMemo(() => {
    return formatCurrency(values.reduce((acc, curr) => acc.add(currency(curr)), currency(0, { precision: 0 })));
  }, [values]);

  return (
    <Stack divider={<Divider />}>
      {!hideHeaderTotal && <ExpenseHeading title={'Total'} value={totalExpenses} background />}

      <ExpenseHeading
        title={'Type'}
        value={'Monthly Total'}
        background
        sx={{ position: 'sticky', top: 0, zIndex: 1 }}
      />

      <ExpenseItem
        control={control}
        title={'Food & Clothing'}
        name={'foodAndClothing'}
        value={getValues('foodAndClothing')}
      />

      <ExpenseItem control={control} title={'Transport'} name={'transport'} value={getValues('transport')} />

      <ExpenseItem
        control={control}
        title={'Utilities & Rates'}
        name={'utilitiesAndRates'}
        value={getValues('utilitiesAndRates')}
      />

      <ExpenseItem control={control} title={'Lifestyle'} name={'lifestyle'} value={getValues('lifestyle')} />

      <ExpenseItem
        control={control}
        title={'TV & Communication'}
        name={'tvAndCommunication'}
        value={getValues('tvAndCommunication')}
      />

      <ExpenseItem
        control={control}
        title={'Child Care Fees'}
        name={'childCareFees'}
        value={getValues('childCareFees')}
      />

      <ExpenseItem
        control={control}
        title={'Family Maintenance'}
        name={'familyMaintenance'}
        value={getValues('familyMaintenance')}
      />

      <ExpenseItem control={control} title={'Insurance'} name={'insurance'} value={getValues('insurance')} />

      <ExpenseItem control={control} title={'Education'} name={'education'} value={getValues('education')} />

      <ExpenseItem
        control={control}
        title={'Other Living Expenses'}
        name={'otherLivingExpenses'}
        value={getValues('otherLivingExpenses')}
      />

      <ExpenseHeading title={'Total'} value={totalExpenses} background />
    </Stack>
  );
};
