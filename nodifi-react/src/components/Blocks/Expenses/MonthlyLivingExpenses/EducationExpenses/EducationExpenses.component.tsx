import { ExpenseHeading, ExpenseItem, ExpensesProps } from '@/components';
import { totalExpenses } from '@/utils';
import { Divider, Stack } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../Expenses.schema';

export const EducationExpenses = ({ headerTotal, footerTotal, ...rest }: ExpensesProps) => {
  const { getValues, watch } = useFormContext<ExpensesSchemaType>();

  const expenseValues = watch([
    'education.earlyChildhoodEducation',
    'education.publicSchooling',
    'education.privateSchooling',
    'education.higherEducationAndCourses',
  ]);

  const total = useMemo(() => totalExpenses(expenseValues), [expenseValues]);

  return (
    <Stack divider={<Divider />}>
      {headerTotal && <ExpenseHeading title={'Education'} value={total} />}

      <ExpenseItem
        title={'Early Childhood Education'}
        name={'education.earlyChildhoodEducation'}
        value={getValues('education.earlyChildhoodEducation')}
        {...rest}
      />

      <ExpenseItem
        title={'Public Schooling'}
        name={'education.publicSchooling'}
        value={getValues('education.publicSchooling')}
        {...rest}
      />

      <ExpenseItem
        title={'Private Schooling'}
        name={'education.privateSchooling'}
        value={getValues('education.privateSchooling')}
        {...rest}
      />

      <ExpenseItem
        title={'Higher Education and Courses'}
        name={'education.higherEducationAndCourses'}
        value={getValues('education.higherEducationAndCourses')}
        {...rest}
      />

      {footerTotal && <ExpenseHeading title={'Total'} value={total} background />}
    </Stack>
  );
};
