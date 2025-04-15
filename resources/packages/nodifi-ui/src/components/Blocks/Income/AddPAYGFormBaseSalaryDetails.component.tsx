import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';
import { incomeFrequencyOptions } from '../../../constants';
import { IndividualIncomeBaseSalaryFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

export const AddPAYGFormBaseSalaryDetails = () => {
  const {
    formState: { errors },
    control,
  } = useFormContext<IndividualIncomeBaseSalaryFormSchemaType>();

  return (
    <Stack spacing={1}>
      <Typography variant={'h5'}>Base Salary / Wage Details</Typography>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          label={'Net Standard Pay'}
          fieldId={'netStandardPay'}
          error={!!errors.individualIncomeBaseSalary?.netStandardPay}
          errorMessage={errors.individualIncomeBaseSalary?.netStandardPay?.message}
          renderField={() => (
            <CurrencyField
              control={control}
              name={'individualIncomeBaseSalary.netStandardPay'}
              id={'netStandardPay'}
              placeholder={'0'}
            />
          )}
        />

        <FieldWrapper
          fieldId={'baseSalaryIncomePeriod'}
          label={'Income Period'}
          error={!!errors.individualIncomeBaseSalary?.incomePeriod}
          errorMessage={errors.individualIncomeBaseSalary?.incomePeriod?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'individualIncomeBaseSalary.incomePeriod'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'baseSalaryIncomePeriod'}
                  onChange={(_, data) => {
                    onChange(data ?? null);
                  }}
                  value={value ?? null}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={incomeFrequencyOptions.map((o) => o.value)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          label={'Gross Annual Income'}
          fieldId={'grossAnnualIncome'}
          error={!!errors.individualIncomeBaseSalary?.grossAnnualIncome}
          errorMessage={errors.individualIncomeBaseSalary?.grossAnnualIncome?.message}
          renderField={(error) => (
            <CurrencyField
              id={'grossAnnualIncome'}
              placeholder={'0'}
              error={error}
              control={control}
              name={'individualIncomeBaseSalary.grossAnnualIncome'}
            />
          )}
        />
      </LayoutGrid>
    </Stack>
  );
};
