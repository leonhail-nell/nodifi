import { Divider, Stack } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../../schemas';
import { totalExpenses } from '../../../utils';
import { ExpenseHeading } from './ExpenseHeading.component';
import { ExpenseItem } from './ExpenseItem.component';
import { ExpensesProps } from './MonthlyLivingExpenses.component';

export const OtherGeneralLivingExpenses = ({ headerTotal, footerTotal, ...rest }: ExpensesProps) => {
  const { getValues, control, watch } = useFormContext<ExpensesSchemaType>();

  const expenseValues = watch([
    'otherGeneralLiving.groceriesFoodAndAlcohol',
    'otherGeneralLiving.clothingAndPersonalCare',
    'otherGeneralLiving.medicalAndHealth',
    'otherGeneralLiving.recreationAndEntertainment',
    'otherGeneralLiving.holidaysAndTravel',
    'otherGeneralLiving.gambling',
    'otherGeneralLiving.publicTransportAndParking',
    'otherGeneralLiving.petCare',
    'otherGeneralLiving.familyMaintenance',
    'otherGeneralLiving.otherGeneralLiving',
  ]);

  const total = useMemo(() => totalExpenses(expenseValues), [expenseValues]);

  return (
    <Stack divider={<Divider />}>
      {headerTotal && <ExpenseHeading title={'Other General Living'} value={total} />}

      <ExpenseItem
        control={control}
        title={'Groceries, Food, and Alcohol'}
        name={'otherGeneralLiving.groceriesFoodAndAlcohol'}
        value={getValues('otherGeneralLiving.groceriesFoodAndAlcohol')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Clothing and Personal Care'}
        name={'otherGeneralLiving.clothingAndPersonalCare'}
        value={getValues('otherGeneralLiving.clothingAndPersonalCare')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Medical and Health'}
        name={'otherGeneralLiving.medicalAndHealth'}
        value={getValues('otherGeneralLiving.medicalAndHealth')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Recreation and Entertainment'}
        name={'otherGeneralLiving.recreationAndEntertainment'}
        value={getValues('otherGeneralLiving.recreationAndEntertainment')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Holiday and Travel'}
        name={'otherGeneralLiving.holidaysAndTravel'}
        value={getValues('otherGeneralLiving.holidaysAndTravel')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Gambling'}
        name={'otherGeneralLiving.gambling'}
        value={getValues('otherGeneralLiving.gambling')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Public Transport and Parking'}
        name={'otherGeneralLiving.publicTransportAndParking'}
        value={getValues('otherGeneralLiving.publicTransportAndParking')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Pet Care'}
        name={'otherGeneralLiving.petCare'}
        value={getValues('otherGeneralLiving.petCare')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Family Maintenance'}
        name={'otherGeneralLiving.familyMaintenance'}
        value={getValues('otherGeneralLiving.familyMaintenance')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Other General Living'}
        name={'otherGeneralLiving.otherGeneralLiving'}
        value={getValues('otherGeneralLiving.otherGeneralLiving')}
        {...rest}
      />

      {footerTotal && <ExpenseHeading title={'Total'} value={total} background />}
    </Stack>
  );
};
