import { ExpenseHeading, ExpenseItem, ExpensesProps } from '@/components';
import { totalExpenses } from '@/utils';
import { Divider, Stack } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../Expenses.schema';

export const InsuranceExpenses = ({ headerTotal, footerTotal, ...rest }: ExpensesProps) => {
  const { getValues, watch } = useFormContext<ExpensesSchemaType>();
  const expenseValues = watch([
    'insurances.homeAndContentsInsurance',
    'insurances.motorVehicleInsurance',
    'insurances.otherVehicleInsurance',
    'insurances.healthInsurance',
    'insurances.sicknessAccidentIncomeLifeInsurance',
    'insurances.otherInsurance',
  ]);

  const total = useMemo(() => totalExpenses(expenseValues), [expenseValues]);

  return (
    <Stack divider={<Divider />}>
      {headerTotal && <ExpenseHeading title={'Insurances'} value={total} />}

      <ExpenseItem
        title={'Home and Contents Insurance'}
        name={'insurances.homeAndContentsInsurance'}
        value={getValues('insurances.homeAndContentsInsurance')}
        {...rest}
      />

      <ExpenseItem
        title={'Motor Vehicle Insurance'}
        name={'insurances.motorVehicleInsurance'}
        value={getValues('insurances.motorVehicleInsurance')}
        {...rest}
      />

      <ExpenseItem
        title={'Other Vehicle Insurance'}
        name={'insurances.otherVehicleInsurance'}
        value={getValues('insurances.otherVehicleInsurance')}
        {...rest}
      />

      <ExpenseItem
        title={'Health Insurance'}
        name={'insurances.healthInsurance'}
        value={getValues('insurances.healthInsurance')}
        {...rest}
      />

      <ExpenseItem
        title={'Sickness Accident Income Life Insurance'}
        name={'insurances.sicknessAccidentIncomeLifeInsurance'}
        value={getValues('insurances.sicknessAccidentIncomeLifeInsurance')}
        {...rest}
      />

      <ExpenseItem
        title={'Other Insurance'}
        name={'insurances.otherInsurance'}
        value={getValues('insurances.otherInsurance')}
        {...rest}
      />

      {footerTotal && <ExpenseHeading title={'Total'} value={total} background />}
    </Stack>
  );
};
