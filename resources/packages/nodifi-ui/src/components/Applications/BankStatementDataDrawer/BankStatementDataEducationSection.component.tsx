import { TableCell, Typography } from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { useMemo } from 'react';
import { useFormContext } from 'react-hook-form';
import { StyledTableRow } from '../..';
import { BankStatementDataLivingExpensesSchemaType } from '../../../schemas';
import { totalExpenses } from '../../../utils';
import { BankStatementDataTableRow } from './BankStatementDataTableRow.component';

type BankStatementDataEducationSectionProps = {
  data: BankStatementDataLivingExpensesSchemaType['education'];
  bankStatementLivingExpenses?: App.BankStatements.Data.Responses.MappedLivingExpenseData;
};

export const BankStatementDataEducationSection = ({
  data,
  bankStatementLivingExpenses,
}: BankStatementDataEducationSectionProps) => {
  const { control, watch } = useFormContext<BankStatementDataLivingExpensesSchemaType>();

  const educationValues = watch([
    'education.earlyChildhoodEducation',
    'education.publicSchooling',
    'education.privateSchooling',
    'education.higherEducationAndCourses',
  ]);
  const educationTotal = useMemo(() => totalExpenses(educationValues), [educationValues]);

  return (
    <>
      <StyledTableRow noCursor noHover>
        <TableCell colSpan={2}>
          <Typography variant={'body2'}>Education</Typography>
        </TableCell>
        <TableCell sx={{ pr: 3 }} align={'right'}>
          {formatCurrency(educationTotal, 0)}
        </TableCell>
      </StyledTableRow>
      <BankStatementDataTableRow
        title={'Early Childhood Education'}
        control={control}
        name={'education.earlyChildhoodEducation'}
        toggleName={'education.earlyChildhoodEducationToggle'}
        currentValue={data.earlyChildhoodEducation}
      />
      <BankStatementDataTableRow
        title={'Public Schooling'}
        control={control}
        name={'education.publicSchooling'}
        toggleName={'education.publicSchoolingToggle'}
        currentValue={data.publicSchooling}
      />
      <BankStatementDataTableRow
        title={'Private Schooling'}
        control={control}
        name={'education.privateSchooling'}
        toggleName={'education.privateSchoolingToggle'}
        currentValue={data.privateSchooling}
        bankStatementValue={bankStatementLivingExpenses?.privateSchooling.value}
      />
      <BankStatementDataTableRow
        title={'Higher Education and Courses'}
        control={control}
        name={'education.higherEducationAndCourses'}
        toggleName={'education.higherEducationAndCoursesToggle'}
        currentValue={data.higherEducationAndCourses}
      />
    </>
  );
};
