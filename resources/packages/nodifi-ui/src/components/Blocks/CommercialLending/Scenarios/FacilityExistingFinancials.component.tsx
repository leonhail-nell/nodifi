import { Autocomplete, FormControlLabel, InputAdornment, Stack, TextField, Typography } from '@mui/material';
import { EnumsCommercialLendingProduct, EnumsCommercialLendingRepaymentType } from '@nodifi/types';
import { useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { NumericFormat } from 'react-number-format';
import { SaveScenarioFacilitySchemaType } from '../../../../schemas';
import { removeNonNumeric } from '../../../../utils';
import { KeyValue } from '../../../common/KeyValue.component';
import { LayoutGrid } from '../../../common/LayoutGrid/LayoutGrid';
import { CheckboxField } from '../../../Forms/CheckboxField.component';
import { CurrencyField } from '../../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../../../Forms/PercentageField.component';

interface FacilityExistingFinancialsProps {
  lenders: App.ApplicationForms.Enquiry.Data.Responses.CommercialLenderData[];
  calculations?: App.ApplicationForms.CommercialScenarios.Data.Facilities.CalculateScenarioFacilityRepaymentsData;
  isCalculating: boolean;
}

export const FacilityExistingFinancials = ({
  lenders,
  calculations,
  isCalculating,
}: FacilityExistingFinancialsProps) => {
  const {
    formState: { errors },
    watch,
    control,
    register,
  } = useFormContext<SaveScenarioFacilitySchemaType>();

  const existingHasManualCalculation = watch('existing.hasManualRepaymentsCalculation');
  const existingBuffer = watch('existing.interestRateBuffer');

  const shouldShowBuffer = useMemo(() => {
    return existingBuffer !== undefined && parseFloat(existingBuffer) > 0;
  }, [existingBuffer]);

  return (
    <Stack>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          label={'Amount Financed'}
          fieldId={'existing.amountFinanced'}
          error={!!errors.existing?.amountFinanced}
          errorMessage={errors.existing?.amountFinanced?.message}
          renderField={() => (
            <CurrencyField
              control={control}
              name={'existing.amountFinanced'}
              id={'existingAmountFinanced'}
              placeholder={'0'}
            />
          )}
        />

        <FieldWrapper
          label={'Product'}
          fieldId={'existing.product'}
          error={!!errors.existing?.product}
          errorMessage={errors.existing?.product?.message}
          renderField={(error) => (
            <Controller
              shouldUnregister
              control={control}
              name={'existing.product'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'existing.product'}
                  onChange={(_, data) => {
                    onChange(data ?? null);
                  }}
                  value={value ?? null}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={Object.values(EnumsCommercialLendingProduct)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          label={'Lender'}
          fieldId={'existing.lender'}
          error={!!errors.existing?.lender}
          errorMessage={errors.existing?.lender?.message}
          renderField={() => (
            <Controller
              control={control}
              name={`existing.lender`}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'lender'}
                  freeSolo
                  fullWidth
                  selectOnFocus
                  filterSelectedOptions
                  openOnFocus={false}
                  value={value ?? null}
                  onChange={(_, data) => onChange(data ?? null)}
                  options={lenders.map((l) => l.label)}
                  renderInput={(params) => {
                    return (
                      <TextField
                        {...params}
                        {...field}
                        value={value ?? null}
                        onChange={(ev) => onChange(ev.target.value)}
                        inputRef={ref}
                      />
                    );
                  }}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          label={'Term'}
          fieldId={'existing.term'}
          error={!!errors.existing?.term}
          errorMessage={errors.existing?.term?.message}
          renderField={() => (
            <Controller
              control={control}
              name={`existing.term`}
              render={({ field: { ref, onChange: setFormState, ...restField } }) => (
                <NumericFormat
                  customInput={TextField}
                  placeholder={'0'}
                  decimalScale={2}
                  allowNegative={false}
                  onChange={(e) => {
                    setFormState(Number(removeNonNumeric(e.target.value)));
                  }}
                  {...restField}
                  InputProps={{
                    endAdornment: <InputAdornment position="end">months</InputAdornment>,
                    inputProps: { style: { textAlign: 'right' } },
                    ref,
                  }}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          label={'Repayment Type'}
          fieldId={'existing.repaymentType'}
          error={!!errors.existing?.repaymentType}
          errorMessage={errors.existing?.repaymentType?.message}
          renderField={(error) => (
            <Controller
              shouldUnregister
              control={control}
              name={'existing.repaymentType'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'existing.repaymentType'}
                  onChange={(_, data) => {
                    onChange(data ?? null);
                  }}
                  value={value ?? null}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={Object.values(EnumsCommercialLendingRepaymentType)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'existing.interestRate'}
          label={'Interest Rate'}
          error={!!errors.existing?.interestRate}
          errorMessage={errors.existing?.interestRate?.message}
          renderField={(error, id) => (
            <PercentageField id={id} control={control} name={'existing.interestRate'} error={error} />
          )}
        />

        <FieldWrapper
          fieldId={'existing.interestRateBuffer'}
          label={'Buffer'}
          error={!!errors.existing?.interestRateBuffer}
          errorMessage={errors.existing?.interestRateBuffer?.message}
          renderField={(error, id) => (
            <PercentageField id={id} control={control} name={'existing.interestRateBuffer'} error={error} />
          )}
        />

        <FieldWrapper
          fieldId={'existing.loanReference'}
          label={'Loan Reference'}
          error={!!errors.existing?.loanReference}
          errorMessage={errors.existing?.loanReference?.message}
          renderField={(error, id) => (
            <TextField {...register('existing.loanReference')} id={id} name={'existing.loanReference'} error={error} />
          )}
        />
      </LayoutGrid>

      <Stack direction="row" justifyContent="space-between" alignItems="center">
        <Typography variant="h6">Repayment</Typography>

        <FormControlLabel
          sx={{ marginRight: 3, marginLeft: 0 }}
          label={'Manual Calculation'}
          control={<CheckboxField control={control} name={'existing.hasManualRepaymentsCalculation'} />}
        />
      </Stack>

      <Stack spacing={0}>
        <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
          <Typography variant="body2">Actual</Typography>
          {shouldShowBuffer && <Typography variant="body2">Buffer</Typography>}
        </LayoutGrid>
        {existingHasManualCalculation && (
          <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
            <FieldWrapper
              label={'Monthly Repayment'}
              fieldId={'existing.manualMonthlyRepayment'}
              error={!!errors.existing?.manualMonthlyRepayment}
              errorMessage={errors.existing?.manualMonthlyRepayment?.message}
              renderField={() => (
                <CurrencyField
                  control={control}
                  name={'existing.manualMonthlyRepayment'}
                  id={'existing.manualMonthlyRepayment'}
                  placeholder={'0'}
                />
              )}
            />
            <FieldWrapper
              label={'Annual Repayment'}
              fieldId={'existing.manualAnnualRepayment'}
              error={!!errors.existing?.manualAnnualRepayment}
              errorMessage={errors.existing?.manualAnnualRepayment?.message}
              renderField={() => (
                <CurrencyField
                  control={control}
                  name={'existing.manualAnnualRepayment'}
                  id={'existing.manualAnnualRepayment'}
                  placeholder={'0'}
                />
              )}
            />
            {shouldShowBuffer && (
              <FieldWrapper
                label={'Monthly Repayment'}
                fieldId={'existing.manualBufferedMonthlyRepayment'}
                error={!!errors.existing?.manualBufferedMonthlyRepayment}
                errorMessage={errors.existing?.manualBufferedMonthlyRepayment?.message}
                renderField={() => (
                  <CurrencyField
                    shouldUnregister
                    control={control}
                    name={'existing.manualBufferedMonthlyRepayment'}
                    id={'existing.manualBufferedMonthlyRepayment'}
                    placeholder={'0'}
                  />
                )}
              />
            )}
            {shouldShowBuffer && (
              <FieldWrapper
                label={'Annual Repayment'}
                fieldId={'existing.manualBufferedAnnualRepayment'}
                error={!!errors.existing?.manualBufferedAnnualRepayment}
                errorMessage={errors.existing?.manualBufferedAnnualRepayment?.message}
                renderField={() => (
                  <CurrencyField
                    shouldUnregister
                    control={control}
                    name={'existing.manualBufferedAnnualRepayment'}
                    id={'existing.manualBufferedAnnualRepayment'}
                    placeholder={'0'}
                  />
                )}
              />
            )}
          </LayoutGrid>
        )}
        {!existingHasManualCalculation && (
          <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
            <KeyValue
              data-testid="existing-calculated-monthly-repayment"
              keyText="Monthly Repayments"
              valueText={calculations?.existing?.actualMonthlyRepayment.currency}
              showSkeleton
              isLoading={isCalculating}
            />
            <KeyValue
              data-testid="existing-calculated-annual-repayment"
              keyText="Annual Repayments"
              valueText={calculations?.existing?.actualAnnualRepayment.currency}
              showSkeleton
              isLoading={isCalculating}
            />
            {shouldShowBuffer && (
              <KeyValue
                data-testid="existing-calculated-buffered-monthly-repayment"
                keyText="Monthly Repayments"
                valueText={calculations?.existing?.bufferMonthlyRepayment.currency}
                showSkeleton
                isLoading={isCalculating}
              />
            )}
            {shouldShowBuffer && (
              <KeyValue
                data-testid="existing-calculated-buffered-annual-repayment"
                keyText="Annual Repayments"
                valueText={calculations?.existing?.bufferAnnualRepayment.currency}
                showSkeleton
                isLoading={isCalculating}
              />
            )}
          </LayoutGrid>
        )}
      </Stack>
    </Stack>
  );
};
