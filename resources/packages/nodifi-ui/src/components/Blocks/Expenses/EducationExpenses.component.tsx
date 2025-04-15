import { Divider, Stack } from '@mui/material';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../../schemas';
import { totalExpenses } from '../../../utils';
import { ExpenseHeading } from './ExpenseHeading.component';
import { ExpenseItem } from './ExpenseItem.component';
import { ExpensesProps } from './MonthlyLivingExpenses.component';

export const EducationExpenses = ({ headerTotal, footerTotal, ...rest }: ExpensesProps) => {
  const { control, getValues, watch } = useFormContext<ExpensesSchemaType>();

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
        control={control}
        title={'Early Childhood Education'}
        name={'education.earlyChildhoodEducation'}
        value={getValues('education.earlyChildhoodEducation')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Public Schooling'}
        name={'education.publicSchooling'}
        value={getValues('education.publicSchooling')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Private Schooling'}
        name={'education.privateSchooling'}
        value={getValues('education.privateSchooling')}
        {...rest}
      />

      <ExpenseItem
        control={control}
        title={'Higher Education and Courses'}
        name={'education.higherEducationAndCourses'}
        value={getValues('education.higherEducationAndCourses')}
        {...rest}
      />

      {footerTotal && <ExpenseHeading title={'Total'} value={total} background />}
    </Stack>
  );
};
