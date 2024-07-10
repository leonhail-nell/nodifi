import { CurrencyField, FieldWrapper, LayoutGrid } from '@/components';
import { IndividualIncomeBaseSalaryFormSchemaType } from '@/schemas';
import { NodifiEnumKindsIncome, NodifiEnumValuesFrequency } from '@/types/enums';
import { itemExists } from '@/utils';
import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';

type IndividualIncomeBaseSalaryProps = {
  kind: string;
};

export const AddPAYGFormBaseSalaryDetails = ({ kind }: IndividualIncomeBaseSalaryProps) => {
  const {
    formState: { errors },
    control,
  } = useFormContext<IndividualIncomeBaseSalaryFormSchemaType>();

  return (
    <Stack spacing={1}>
      <Typography variant={'h5'}>Base Salary / Wage Details</Typography>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        {itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) && (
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
        )}

        {itemExists([NodifiEnumKindsIncome.PAYGEmployment], kind) && (
          <FieldWrapper
            fieldId={'baseSalaryIncomePeriod'}
            label={'Income Period'}
            error={!!errors.individualIncomeBaseSalary?.incomePeriod}
            errorMessage={errors.individualIncomeBaseSalary?.incomePeriod?.message}
            renderField={(error) => (
              <Controller
                shouldUnregister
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
                    options={Object.values(NodifiEnumValuesFrequency)}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        )}

        {itemExists([NodifiEnumKindsIncome.PAYGEmployment, NodifiEnumKindsIncome.SelfEmployed], kind) && (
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
        )}

        {itemExists([NodifiEnumKindsIncome.SelfEmployed], kind) && (
          <FieldWrapper
            label={'Net Monthly Amount'}
            fieldId={'netMonthlyAmount'}
            error={!!errors.individualIncomeBaseSalary?.netMonthlyAmount}
            errorMessage={errors.individualIncomeBaseSalary?.netMonthlyAmount?.message}
            renderField={(error) => (
              <CurrencyField
                id={'netMonthlyAmount'}
                placeholder={'0'}
                error={error}
                control={control}
                name={'individualIncomeBaseSalary.netMonthlyAmount'}
              />
            )}
          />
        )}
      </LayoutGrid>
    </Stack>
  );
};
