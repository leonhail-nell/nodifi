import { Divider, Stack } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../../schemas';
import { totalExpenses } from '../../../utils';
import { ExpenseHeading } from './ExpenseHeading.component';
import { ExpenseItem } from './ExpenseItem.component';
import { ExpensesProps } from './MonthlyLivingExpenses.component';

export const UtilitiesAndCommunicationExpenses = ({ headerTotal, footerTotal, ...rest }: ExpensesProps) => {
  const { control, getValues, watch } = useFormContext<ExpensesSchemaType>();

  const expenseValues = watch([
    'utilitiesAndCommunications.electricity',
    'utilitiesAndCommunications.gas',
    'utilitiesAndCommunications.water',
    'utilitiesAndCommunications.phoneAndInternet',
    'utilitiesAndCommunications.payTvAndStreamingServices',
  ]);

  const total = useMemo(() => totalExpenses(expenseValues), [expenseValues]);

  return (
    <Stack divider={<Divider />}>
      {headerTotal && <ExpenseHeading title={'Utilities & Communications'} value={total} />}

      <ExpenseItem
        control={control}
        title={'Electricity'}
        name={'utilitiesAndCommunications.electricity'}
        value={getValues('utilitiesAndCommunications.electricity')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Gas'}
        name={'utilitiesAndCommunications.gas'}
        value={getValues('utilitiesAndCommunications.gas')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Water'}
        name={'utilitiesAndCommunications.water'}
        value={getValues('utilitiesAndCommunications.water')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Phone and Internet'}
        name={'utilitiesAndCommunications.phoneAndInternet'}
        value={getValues('utilitiesAndCommunications.phoneAndInternet')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Pay TV and Streaming Services'}
        name={'utilitiesAndCommunications.payTvAndStreamingServices'}
        value={getValues('utilitiesAndCommunications.payTvAndStreamingServices')}
        {...rest}
      />

      {footerTotal && <ExpenseHeading title={'Total'} value={total} background />}
    </Stack>
  );
};
