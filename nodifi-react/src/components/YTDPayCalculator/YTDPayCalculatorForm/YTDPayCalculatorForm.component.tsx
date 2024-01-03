import { CurrencyField, FieldWrapper } from '@/components';
import { DateFormat, ytdPayCalculatorFinancialYear, ytdPayCalculatorFrequency } from '@/constants';
import { LoadingButton } from '@mui/lab';
import { Autocomplete, Stack, TextField } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { Controller, useFormContext } from 'react-hook-form';
import { type YTDPayCalculatorFormSchemaType } from './YTDPayCalculatorForm.schema';
import { YTDPayCalculatorFormProps } from './YTDPayCalculatorForm.types';

export const YTDPayCalculatorForm = ({ loading, onCalculate }: YTDPayCalculatorFormProps) => {
  const {
    formState: { errors },
    control,
    watch,
  } = useFormContext<YTDPayCalculatorFormSchemaType>();

  const financialYearStart = watch('financialYearStart');

  return (
    <Stack spacing={1}>
      <Stack
        direction="row"
        spacing={1}
        justifyContent="space-between"
        alignItems="end"
        flexWrap={{ xs: 'wrap', sm: 'nowrap' }}
        useFlexGap
      >
        <FieldWrapper
          fieldId="financialYearStart"
          label="Financial Year Start"
          error={!!errors.financialYearStart}
          errorMessage={errors.financialYearStart?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="financialYearStart"
              render={({ field: { value, ref, onChange, ...field } }) => (
                <Autocomplete
                  id="financialYearStart"
                  onChange={(_, data) => {
                    onChange(data);
                  }}
                  {...field}
                  disableClearable
                  value={value ?? null}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={ytdPayCalculatorFinancialYear}
                  renderInput={(params) => <TextField {...params} {...field} inputRef={ref} error={error} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId="paidToDate"
          label="Pay Period Ending"
          error={!!errors.paidToDate}
          errorMessage={errors.paidToDate?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="paidToDate"
              render={({ field: { value, ref, onChange, ...field } }) => (
                <DesktopDatePicker
                  inputRef={ref}
                  format={DateFormat.DAY_MONTH_YEAR}
                  value={value ?? null}
                  minDate={new Date(parseInt(financialYearStart), 6, 1)}
                  maxDate={new Date(parseInt(financialYearStart) + 1, 5, 30)}
                  onChange={(value) => {
                    onChange(value);
                  }}
                  {...field}
                  slotProps={{
                    textField: { error: error, id: 'paidToDate' },
                  }}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId="payFrequency"
          label="Pay Frequency"
          error={!!errors.payFrequency}
          errorMessage={errors.payFrequency?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="payFrequency"
              render={({ field: { value, ref, onChange, ...field } }) => (
                <Autocomplete
                  id="payFrequency"
                  onChange={(_, data) => {
                    onChange(data);
                  }}
                  {...field}
                  disableClearable
                  value={value ?? null}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={ytdPayCalculatorFrequency}
                  renderInput={(params) => <TextField {...params} {...field} inputRef={ref} error={error} />}
                />
              )}
            />
          )}
        />
      </Stack>

      <Stack
        direction="row"
        spacing={1}
        justifyContent="space-between"
        alignItems="center"
        flexWrap={{ xs: 'wrap', sm: 'nowrap' }}
        useFlexGap
      >
        <FieldWrapper
          fieldId="income"
          label="Year To Date Income"
          error={!!errors.income}
          errorMessage={errors.income?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="income"
              render={({ field: { value, ref, onChange, ...field } }) => (
                <CurrencyField
                  id="income"
                  inputRef={ref}
                  fullWidth
                  value={value}
                  onChange={(data) => onChange(data)}
                  {...field}
                  error={error}
                  currencyOptions={{
                    min: 0,
                    precision: 0,
                    thousandSeparator: '',
                  }}
                />
              )}
            />
          )}
          sx={{ width: '33.333333%', pr: 1 }}
        />

        <LoadingButton variant="contained" loading={loading} size="large" onClick={onCalculate}>
          Calculate
        </LoadingButton>
      </Stack>
    </Stack>
  );
};
