import { ExpenseHeading, ExpenseItem, ExpensesProps } from '@/components';
import { totalExpenses } from '@/utils';
import { Divider, Stack } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../Expenses.schema';

export const OtherGeneralLivingExpenses = ({ headerTotal, footerTotal, ...rest }: ExpensesProps) => {
  const { getValues, watch } = useFormContext<ExpensesSchemaType>();

  const expenseValues = watch([
    'otherGeneralLiving.groceriesFoodAndAlcohol',
    'otherGeneralLiving.clothingAndPersonalCare',
    'otherGeneralLiving.medicalAndHealth',
    'otherGeneralLiving.recreationAndEntertainment',
    'otherGeneralLiving.holidayAndTravel',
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
        title={'Groceries, Food, and Alcohol'}
        name={'otherGeneralLiving.groceriesFoodAndAlcohol'}
        value={getValues('otherGeneralLiving.groceriesFoodAndAlcohol')}
        {...rest}
      />

      <ExpenseItem
        title={'Clothing and Personal Care'}
        name={'otherGeneralLiving.clothingAndPersonalCare'}
        value={getValues('otherGeneralLiving.clothingAndPersonalCare')}
        {...rest}
      />

      <ExpenseItem
        title={'Medical and Health'}
        name={'otherGeneralLiving.medicalAndHealth'}
        value={getValues('otherGeneralLiving.medicalAndHealth')}
        {...rest}
      />

      <ExpenseItem
        title={'Recreation and Entertainment'}
        name={'otherGeneralLiving.recreationAndEntertainment'}
        value={getValues('otherGeneralLiving.recreationAndEntertainment')}
        {...rest}
      />

      <ExpenseItem
        title={'Holiday and Travel'}
        name={'otherGeneralLiving.holidayAndTravel'}
        value={getValues('otherGeneralLiving.holidayAndTravel')}
        {...rest}
      />

      <ExpenseItem
        title={'Gambling'}
        name={'otherGeneralLiving.gambling'}
        value={getValues('otherGeneralLiving.gambling')}
        {...rest}
      />

      <ExpenseItem
        title={'Public Transport and Parking'}
        name={'otherGeneralLiving.publicTransportAndParking'}
        value={getValues('otherGeneralLiving.publicTransportAndParking')}
        {...rest}
      />

      <ExpenseItem
        title={'Pet Care'}
        name={'otherGeneralLiving.petCare'}
        value={getValues('otherGeneralLiving.petCare')}
        {...rest}
      />

      <ExpenseItem
        title={'Family Maintenance'}
        name={'otherGeneralLiving.familyMaintenance'}
        value={getValues('otherGeneralLiving.familyMaintenance')}
        {...rest}
      />

      <ExpenseItem
        title={'Other General Living'}
        name={'otherGeneralLiving.otherGeneralLiving'}
        value={getValues('otherGeneralLiving.otherGeneralLiving')}
        {...rest}
      />

      {footerTotal && <ExpenseHeading title={'Total'} value={total} background />}
    </Stack>
  );
};
