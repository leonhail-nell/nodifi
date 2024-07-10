import { CurrencyField, FieldWrapper, LayoutGrid } from '@/components';
import { IndividualIncomeBaseSalaryFormSchemaType } from '@/schemas';
import { Stack, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const AddSelfEmployedFormBaseSalaryDetails = () => {
  const {
    formState: { errors },
    control,
  } = useFormContext<IndividualIncomeBaseSalaryFormSchemaType>();

  return (
    <Stack spacing={1}>
      <Typography variant={'h5'}>Base Salary / Wage Details</Typography>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          label={'Gross Annual Income'}
          fieldId={'grossAnnualIncome'}
          error={!!errors.individualIncomeBaseSalary?.grossAnnualIncome}
          errorMessage={errors.individualIncomeBaseSalary?.grossAnnualIncome?.message}
          renderField={(error, id) => (
            <CurrencyField
              id={id}
              error={error}
              placeholder={'0'}
              control={control}
              name={'individualIncomeBaseSalary.grossAnnualIncome'}
            />
          )}
        />

        <FieldWrapper
          label={'Net Monthly Amount'}
          fieldId={'netMonthlyAmount'}
          error={!!errors.individualIncomeBaseSalary?.netMonthlyAmount}
          errorMessage={errors.individualIncomeBaseSalary?.netMonthlyAmount?.message}
          renderField={(error, id) => (
            <CurrencyField
              id={id}
              error={error}
              control={control}
              name={'individualIncomeBaseSalary.netMonthlyAmount'}
              placeholder={'0'}
            />
          )}
        />
      </LayoutGrid>
    </Stack>
  );
};
