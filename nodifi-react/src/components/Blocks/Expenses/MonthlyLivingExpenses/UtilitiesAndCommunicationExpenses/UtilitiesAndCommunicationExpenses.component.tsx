import { ExpenseHeading, ExpenseItem, ExpensesProps } from '@/components';
import { totalExpenses } from '@/utils';
import { Divider, Stack } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../Expenses.schema';

export const UtilitiesAndCommunicationExpenses = ({ headerTotal, footerTotal, ...rest }: ExpensesProps) => {
  const { getValues, watch } = useFormContext<ExpensesSchemaType>();

  const expenseValues = watch([
    'utilitiesAndCommunications.electricity',
    'utilitiesAndCommunications.gas',
    'utilitiesAndCommunications.water',
    'utilitiesAndCommunications.phoneAndInternet',
    'utilitiesAndCommunications.payTVandSteamingServices',
  ]);

  const total = useMemo(() => totalExpenses(expenseValues), [expenseValues]);

  return (
    <Stack divider={<Divider />}>
      {headerTotal && <ExpenseHeading title={'Utilities & Communications'} value={total} />}

      <ExpenseItem
        title={'Electricity'}
        name={'utilitiesAndCommunications.electricity'}
        value={getValues('utilitiesAndCommunications.electricity')}
        {...rest}
      />

      <ExpenseItem
        title={'Gas'}
        name={'utilitiesAndCommunications.gas'}
        value={getValues('utilitiesAndCommunications.gas')}
        {...rest}
      />

      <ExpenseItem
        title={'Water'}
        name={'utilitiesAndCommunications.water'}
        value={getValues('utilitiesAndCommunications.water')}
        {...rest}
      />

      <ExpenseItem
        title={'Phone and Internet'}
        name={'utilitiesAndCommunications.phoneAndInternet'}
        value={getValues('utilitiesAndCommunications.phoneAndInternet')}
        {...rest}
      />

      <ExpenseItem
        title={'Pay TV and Streaming Services'}
        name={'utilitiesAndCommunications.payTVandSteamingServices'}
        value={getValues('utilitiesAndCommunications.payTVandSteamingServices')}
        {...rest}
      />

      {footerTotal && <ExpenseHeading title={'Total'} value={total} background />}
    </Stack>
  );
};
