import { CurrencyField, FieldWrapper, LayoutGrid, ToggleButtonField, YTDPayCalculatorFormProps } from '@/components';
import { DateFormat, ytdPayCalculatorFinancialYear, ytdPayCalculatorFrequency } from '@/constants';
import { type YTDPayCalculatorFormSchemaType } from '@/schemas';
import { CalculatorsYearToDateWagesEnumsType } from '@/types/enums';
import { getFinancialYearEnd, getFinancialYearStart } from '@/utils';
import { LoadingButton } from '@mui/lab';
import { Autocomplete, Box, Stack, TextField, ToggleButton } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { useEffect } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

export const YTDPayCalculatorForm = ({ loading, onCalculate }: YTDPayCalculatorFormProps) => {
  const {
    formState: { errors },
    control,
    watch,
    setValue,
  } = useFormContext<YTDPayCalculatorFormSchemaType>();

  const financialYearStart = watch('financialYearStart');
  const isStartedPriorToFinancialYear = watch('isStartedPriorToFinancialYear');

  useEffect(() => {
    const formWatch = watch((value, { name, type }) => {
      if (value.isStartedPriorToFinancialYear && name === 'isStartedPriorToFinancialYear' && type === 'change') {
        setValue('midYearStartDate', null);
      }
    });

    return () => formWatch.unsubscribe();
  }, [watch, setValue]);

  return (
    <Stack spacing={1}>
      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
        <FieldWrapper
          fieldId="financialYearStart"
          label="Financial Year"
          error={!!errors.financialYearStart}
          errorMessage={errors.financialYearStart?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="financialYearStart"
              render={({ field: { value, ref, onChange, ...field } }) => (
                <Autocomplete
                  id="financialYearStart"
                  value={ytdPayCalculatorFinancialYear?.find((ytd) => ytd.value === value)}
                  onChange={(_, data) => onChange(data.value)}
                  disableClearable
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={ytdPayCalculatorFinancialYear}
                  getOptionLabel={(option) => option.label}
                  renderInput={(params) => <TextField {...params} {...field} inputRef={ref} error={error} />}
                  {...field}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'isStartedPriorToFinancialYear'}
          label={'Started Prior to Financial Year?'}
          renderField={() => (
            <ToggleButtonField
              id={'isStartedPriorToFinancialYear'}
              name={'isStartedPriorToFinancialYear'}
              control={control}
              exclusive
            >
              <ToggleButton value={true}>Yes</ToggleButton>
              <ToggleButton value={false}>No</ToggleButton>
            </ToggleButtonField>
          )}
        />

        {!isStartedPriorToFinancialYear ? (
          <FieldWrapper
            fieldId="midYearStartDate"
            label="Start Date"
            error={!!errors.midYearStartDate}
            errorMessage={errors.midYearStartDate?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="midYearStartDate"
                render={({ field: { value, ref, onChange, ...field } }) => (
                  <DesktopDatePicker
                    inputRef={ref}
                    format={DateFormat.DAY_MONTH_YEAR}
                    value={value ?? null}
                    minDate={getFinancialYearStart(financialYearStart)}
                    maxDate={getFinancialYearEnd(financialYearStart)}
                    onChange={(value) => onChange(value)}
                    slotProps={{
                      textField: { error: error, id: 'midYearStartDate' },
                    }}
                    {...field}
                  />
                )}
              />
            )}
          />
        ) : null}
      </LayoutGrid>
      <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, md: 4 }}>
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
                  minDate={getFinancialYearStart(financialYearStart)}
                  maxDate={getFinancialYearEnd(financialYearStart)}
                  onChange={(value) => onChange(value)}
                  slotProps={{
                    textField: { error: error, id: 'paidToDate' },
                  }}
                  {...field}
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
                  onChange={(_, data) => onChange(data)}
                  disableClearable
                  value={value ?? null}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={ytdPayCalculatorFrequency}
                  renderInput={(params) => <TextField {...params} {...field} inputRef={ref} error={error} />}
                  {...field}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId="income"
          label="Year To Date Income"
          error={!!errors.income}
          errorMessage={errors.income?.message}
          renderField={(error) => (
            <CurrencyField id="income" control={control} name={'income'} decimalScale={2} fullWidth error={error} />
          )}
        />
      </LayoutGrid>
      <Stack
        direction="row"
        spacing={1}
        justifyContent="space-between"
        alignItems="center"
        flexWrap={{ xs: 'wrap', sm: 'nowrap' }}
        useFlexGap
      >
        <Box sx={{ width: 270 }}>
          <FieldWrapper
            fieldId={'type'}
            label={'Income Type'}
            renderField={() => (
              <ToggleButtonField id={'type'} name={'type'} control={control} exclusive>
                <ToggleButton value={CalculatorsYearToDateWagesEnumsType.Gross}>
                  {CalculatorsYearToDateWagesEnumsType.Gross}
                </ToggleButton>
                <ToggleButton value={CalculatorsYearToDateWagesEnumsType.Net}>
                  {CalculatorsYearToDateWagesEnumsType.Net}
                </ToggleButton>
              </ToggleButtonField>
            )}
          />
        </Box>
        <LoadingButton variant="contained" loading={loading} onClick={onCalculate} sx={{ mt: 1 }}>
          Calculate
        </LoadingButton>
      </Stack>
    </Stack>
  );
};
