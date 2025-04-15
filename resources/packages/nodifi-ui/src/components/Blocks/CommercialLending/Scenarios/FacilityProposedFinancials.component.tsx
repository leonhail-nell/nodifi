import { Autocomplete, FormControlLabel, InputAdornment, Stack, TextField, Typography } from '@mui/material';
import {
  EnumsCommercialLendingFacilityType,
  EnumsCommercialLendingProduct,
  EnumsCommercialLendingRepaymentType,
} from '@nodifi/types';
import { useEffect, useMemo } from 'react';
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

interface FacilityProposedFinancialsProps {
  lenders: App.ApplicationForms.Enquiry.Data.Responses.CommercialLenderData[];
  calculations?: App.ApplicationForms.CommercialScenarios.Data.Facilities.CalculateScenarioFacilityRepaymentsData;
  isCalculating: boolean;
}

export const FacilityProposedFinancials = ({
  lenders,
  calculations,
  isCalculating,
}: FacilityProposedFinancialsProps) => {
  const {
    formState: { errors },
    watch,
    setValue,
    control,
  } = useFormContext<SaveScenarioFacilitySchemaType>();

  const proposedHasManualCalculation = watch('proposed.hasManualRepaymentsCalculation');
  const proposedBuffer = watch('proposed.interestRateBuffer');

  const facilityType = watch('type');
  const existingProduct = watch('existing.product');
  const existingLender = watch('existing.lender');

  const shouldShowBuffer = useMemo(() => {
    return proposedBuffer !== undefined && parseFloat(proposedBuffer) > 0;
  }, [proposedBuffer]);

  const isExistingToBeUpdated = useMemo(() => {
    return facilityType === EnumsCommercialLendingFacilityType.ExistingToBeUpdated;
  }, [facilityType]);

  useEffect(() => {
    if (isExistingToBeUpdated) {
      setValue('proposed.product', existingProduct);
      setValue('proposed.lender', existingLender);
    }
  }, [existingProduct, existingLender, isExistingToBeUpdated, setValue]);

  return (
    <Stack>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          label={'Amount Financed'}
          fieldId={'proposed.amountFinanced'}
          error={!!errors.proposed?.amountFinanced}
          errorMessage={errors.proposed?.amountFinanced?.message}
          renderField={() => (
            <CurrencyField
              control={control}
              name={'proposed.amountFinanced'}
              id={'proposedAmountFinanced'}
              placeholder={'0'}
            />
          )}
        />

        <FieldWrapper
          label={'Product'}
          fieldId={'proposed.product'}
          error={!!errors.proposed?.product}
          errorMessage={errors.proposed?.product?.message}
          renderField={(error) => (
            <Controller
              shouldUnregister
              control={control}
              name={'proposed.product'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'proposed.product'}
                  disabled={isExistingToBeUpdated}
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
          fieldId={'proposed.lender'}
          error={!!errors.proposed?.lender}
          errorMessage={errors.proposed?.lender?.message}
          renderField={() => (
            <Controller
              control={control}
              name={`proposed.lender`}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'lender'}
                  freeSolo
                  fullWidth
                  selectOnFocus
                  disabled={isExistingToBeUpdated}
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
          fieldId={'proposed.term'}
          error={!!errors.proposed?.term}
          errorMessage={errors.proposed?.term?.message}
          renderField={() => (
            <Controller
              control={control}
              name={`proposed.term`}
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
          fieldId={'proposed.repaymentType'}
          error={!!errors.proposed?.repaymentType}
          errorMessage={errors.proposed?.repaymentType?.message}
          renderField={(error) => (
            <Controller
              shouldUnregister
              control={control}
              name={'proposed.repaymentType'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'proposed.repaymentType'}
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
          fieldId={'proposed.interestRate'}
          label={'Interest Rate'}
          error={!!errors.proposed?.interestRate}
          errorMessage={errors.proposed?.interestRate?.message}
          renderField={(error, id) => (
            <PercentageField id={id} control={control} name={'proposed.interestRate'} error={error} />
          )}
        />

        <FieldWrapper
          fieldId={'proposed.interestRateBuffer'}
          label={'Buffer'}
          error={!!errors.proposed?.interestRateBuffer}
          errorMessage={errors.proposed?.interestRateBuffer?.message}
          renderField={(error, id) => (
            <PercentageField id={id} control={control} name={'proposed.interestRateBuffer'} error={error} />
          )}
        />
      </LayoutGrid>

      <Stack direction="row" justifyContent="space-between" alignItems="center">
        <Typography variant="h6">Repayment</Typography>

        <FormControlLabel
          sx={{ marginRight: 3, marginLeft: 0 }}
          label={'Manual Calculation'}
          control={<CheckboxField control={control} name={'proposed.hasManualRepaymentsCalculation'} />}
        />
      </Stack>

      <Stack spacing={0}>
        <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
          <Typography variant="body2">Actual</Typography>
          {shouldShowBuffer && <Typography variant="body2">Buffer</Typography>}
        </LayoutGrid>
        {proposedHasManualCalculation && (
          <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
            <FieldWrapper
              label={'Monthly Repayment'}
              fieldId={'proposed.manualMonthlyRepayment'}
              error={!!errors.proposed?.manualMonthlyRepayment}
              errorMessage={errors.proposed?.manualMonthlyRepayment?.message}
              renderField={() => (
                <CurrencyField
                  control={control}
                  name={'proposed.manualMonthlyRepayment'}
                  id={'proposed.manualMonthlyRepayment'}
                  placeholder={'0'}
                />
              )}
            />
            <FieldWrapper
              label={'Annual Repayment'}
              fieldId={'proposed.manualAnnualRepayment'}
              error={!!errors.proposed?.manualAnnualRepayment}
              errorMessage={errors.proposed?.manualAnnualRepayment?.message}
              renderField={() => (
                <CurrencyField
                  control={control}
                  name={'proposed.manualAnnualRepayment'}
                  id={'proposed.manualAnnualRepayment'}
                  placeholder={'0'}
                />
              )}
            />
            {shouldShowBuffer && (
              <FieldWrapper
                label={'Monthly Repayment'}
                fieldId={'proposed.manualBufferedMonthlyRepayment'}
                error={!!errors.proposed?.manualBufferedMonthlyRepayment}
                errorMessage={errors.proposed?.manualBufferedMonthlyRepayment?.message}
                renderField={() => (
                  <CurrencyField
                    shouldUnregister
                    control={control}
                    name={'proposed.manualBufferedMonthlyRepayment'}
                    id={'proposed.manualBufferedMonthlyRepayment'}
                    placeholder={'0'}
                  />
                )}
              />
            )}
            {shouldShowBuffer && (
              <FieldWrapper
                label={'Annual Repayment'}
                fieldId={'proposed.manualBufferedAnnualRepayment'}
                error={!!errors.proposed?.manualBufferedAnnualRepayment}
                errorMessage={errors.proposed?.manualBufferedAnnualRepayment?.message}
                renderField={() => (
                  <CurrencyField
                    shouldUnregister
                    control={control}
                    name={'proposed.manualBufferedAnnualRepayment'}
                    id={'proposed.manualBufferedAnnualRepayment'}
                    placeholder={'0'}
                  />
                )}
              />
            )}
          </LayoutGrid>
        )}
        {!proposedHasManualCalculation && (
          <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
            <KeyValue
              data-testid="proposed-calculated-monthly-repayment"
              keyText="Monthly Repayments"
              valueText={calculations?.proposed?.actualMonthlyRepayment.currency}
              showSkeleton
              isLoading={isCalculating}
            />
            <KeyValue
              data-testid="proposed-calculated-annual-repayment"
              keyText="Annual Repayments"
              valueText={calculations?.proposed?.actualAnnualRepayment.currency}
              showSkeleton
              isLoading={isCalculating}
            />
            {shouldShowBuffer && (
              <KeyValue
                data-testid="proposed-calculated-buffered-monthly-repayment"
                keyText="Monthly Repayments"
                valueText={calculations?.proposed?.bufferMonthlyRepayment.currency}
                showSkeleton
                isLoading={isCalculating}
              />
            )}
            {shouldShowBuffer && (
              <KeyValue
                data-testid="proposed-calculated-buffered-annual-repayment"
                keyText="Annual Repayments"
                valueText={calculations?.proposed?.bufferAnnualRepayment.currency}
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
