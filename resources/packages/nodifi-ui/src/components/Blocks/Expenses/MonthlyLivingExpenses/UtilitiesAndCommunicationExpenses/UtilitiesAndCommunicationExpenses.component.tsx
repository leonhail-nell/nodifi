import { ExpenseHeading, ExpenseItem, ExpensesProps } from '@/components';
import { ExpensesSchemaType } from '@/schemas';
import { totalExpenses } from '@/utils';
import { Divider, Stack } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';

export const UtilitiesAndCommunicationExpenses = ({ headerTotal, footerTotal, ...rest }: ExpensesProps) => {
  const { getValues, watch } = useFormContext<ExpensesSchemaType>();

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
        name={'utilitiesAndCommunications.payTvAndStreamingServices'}
        value={getValues('utilitiesAndCommunications.payTvAndStreamingServices')}
        {...rest}
      />

      {footerTotal && <ExpenseHeading title={'Total'} value={total} background />}
    </Stack>
  );
};
