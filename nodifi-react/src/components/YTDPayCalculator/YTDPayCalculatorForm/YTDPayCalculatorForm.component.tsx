import { CurrencyField, FieldWrapper } from '@/components';
import { DateFormat, ytdPayCalculatorFinancialYear, ytdPayCalculatorFrequency } from '@/constants';
import { LoadingButton } from '@mui/lab';
import { Autocomplete, Grid, Stack, TextField } from '@mui/material';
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
    <Grid container spacing={2}>
      <Grid item xs={12} sm={4}>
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
      </Grid>
      <Grid item xs={12} sm={4}>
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
                  sx={{ width: '100%' }}
                  slotProps={{
                    textField: { error: error, id: 'paidToDate' },
                  }}
                />
              )}
            />
          )}
        />
      </Grid>
      <Grid item xs={12} sm={4}>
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
      </Grid>
      <Grid item xs={12} sm={4}>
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
                  sx={{ flexGrow: 1 }}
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
        />
      </Grid>
      <Grid item xs={12} sm={8}>
        <Stack
          direction="row"
          justifyContent="flex-end"
          alignItems="flex-end"
          spacing={2}
          sx={{ height: '100%', py: 2 }}
        >
          <LoadingButton variant="contained" loading={loading} size="large" onClick={onCalculate}>
            Calculate
          </LoadingButton>
        </Stack>
      </Grid>
    </Grid>
  );
};
