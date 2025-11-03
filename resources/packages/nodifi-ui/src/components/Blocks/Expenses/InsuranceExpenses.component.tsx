import { Divider, Stack } from '@mui/material';
import { totalExpenses } from '@nodifi/utils';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../../schemas';
import { ExpenseHeading } from './ExpenseHeading.component';
import { ExpenseItem } from './ExpenseItem.component';
import { ExpensesProps } from './MonthlyLivingExpenses.component';

export const InsuranceExpenses = ({ headerTotal, footerTotal, displayableExpenses, ...rest }: ExpensesProps) => {
  const { control, getValues, watch } = useFormContext<ExpensesSchemaType>();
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
        control={control}
        title={'Home and Contents Insurance'}
        name={'insurances.homeAndContentsInsurance'}
        value={getValues('insurances.homeAndContentsInsurance')}
        {...rest}
      />

      {displayableExpenses?.vehicleExpenses && (
        <ExpenseItem
          control={control}
          title={'Motor Vehicle Insurance'}
          name={'insurances.motorVehicleInsurance'}
          value={getValues('insurances.motorVehicleInsurance')}
          {...rest}
        />
      )}

      {displayableExpenses?.otherVehicleExpenses && (
        <ExpenseItem
          control={control}
          title={'Other Vehicle Insurance'}
          name={'insurances.otherVehicleInsurance'}
          value={getValues('insurances.otherVehicleInsurance')}
          {...rest}
        />
      )}

      <ExpenseItem
        control={control}
        title={'Health Insurance'}
        name={'insurances.healthInsurance'}
        value={getValues('insurances.healthInsurance')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Sickness, Accident, Income, Life Insurance'}
        name={'insurances.sicknessAccidentIncomeLifeInsurance'}
        value={getValues('insurances.sicknessAccidentIncomeLifeInsurance')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Other Insurance'}
        name={'insurances.otherInsurance'}
        value={getValues('insurances.otherInsurance')}
        {...rest}
      />

      {footerTotal && <ExpenseHeading title={'Total'} value={total} background />}
    </Stack>
  );
};
