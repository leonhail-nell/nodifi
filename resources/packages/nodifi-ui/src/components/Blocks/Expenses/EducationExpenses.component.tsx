import { Divider, Stack } from '@mui/material';
import { totalExpenses } from '@nodifi/utils';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { ExpensesSchemaType } from '../../../schemas';
import { ExpenseHeading } from './ExpenseHeading.component';
import { ExpenseItem } from './ExpenseItem.component';
import { ExpensesProps } from './MonthlyLivingExpenses.component';

export const EducationExpenses = ({ headerTotal, footerTotal, displayableExpenses, ...rest }: ExpensesProps) => {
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

      {displayableExpenses?.dependantExpenses && (
        <Stack divider={<Divider />}>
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
        </Stack>
      )}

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
