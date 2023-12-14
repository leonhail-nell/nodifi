import { CurrencyField, FieldWrapper, LoanRequirementsCommercialFormSchemaType, MaskedTextField } from '@/components';
import { LoanTermOptions } from '@/constants';
import { QuoteFormSchemaType } from '@/pages';
import { NodifiEnumValuesPaymentTerm } from '@/types/enums';
import { transformNumberToCurrency } from '@/utils';
import { maskitoNumberOptionsGenerator, maskitoParseNumber } from '@maskito/kit';
import { Autocomplete, Grid, InputAdornment, TextField, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { grey } from '@mui/material/colors';
import { useCallback, useEffect, useMemo } from 'react';
import { Controller, FieldErrorsImpl, useFormContext } from 'react-hook-form';

export const LoanRequirementsForm = () => {
  const {
    formState: { errors },
    getValues,
    register,
    control,
    setValue,
    watch,
    clearErrors,
  } = useFormContext<QuoteFormSchemaType>();
  const purchasePrice = watch('loanRequirements.purchasePrice');
  const cashDeposit = watch('loanRequirements.cashDeposit');
  const tradeInValue = watch('loanRequirements.tradeInValue');
  const payoutAmount = watch('loanRequirements.payoutAmount');
  const balloonMethod = watch('loanRequirements.balloonMethod');

  const calculateRequiredLoanAmount = useCallback(
    (purchasePrice: number, cashDeposit: number, tradeInValue: number, payoutAmount: number) => {
      return purchasePrice - cashDeposit - tradeInValue + payoutAmount;
    },
    []
  );

  const commercialErrors = errors.loanRequirements as FieldErrorsImpl<LoanRequirementsCommercialFormSchemaType>;

  const requiredLoanAmount = useMemo(
    () =>
      calculateRequiredLoanAmount(
        maskitoParseNumber(purchasePrice || '0'),
        maskitoParseNumber(cashDeposit || '0'),
        maskitoParseNumber(tradeInValue || '0'),
        maskitoParseNumber(payoutAmount || '0')
      ),
    [purchasePrice, cashDeposit, tradeInValue, payoutAmount, calculateRequiredLoanAmount]
  );

  useEffect(() => {
    setValue('loanRequirements.requiredLoanAmount', transformNumberToCurrency(requiredLoanAmount, { min: -Infinity }));
  }, [requiredLoanAmount, setValue, clearErrors]);

  return (
    <>
      <Grid container spacing={2}>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="purchasePrice"
            label="Purchase Price"
            error={!!errors.loanRequirements?.purchasePrice}
            errorMessage={errors.loanRequirements?.purchasePrice?.message}
            renderField={() => (
              <CurrencyField
                fullWidth
                id="purchasePrice"
                placeholder="0"
                {...register('loanRequirements.purchasePrice')}
                error={!!errors.loanRequirements?.purchasePrice}
              />
            )}
          />
        </Grid>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="cashDeposit"
            label="Cash Deposit"
            error={!!errors.loanRequirements?.cashDeposit}
            errorMessage={errors.loanRequirements?.cashDeposit?.message}
            renderField={() => (
              <CurrencyField
                fullWidth
                placeholder="0"
                id="cashDeposit"
                {...register('loanRequirements.cashDeposit')}
                error={!!errors.loanRequirements?.cashDeposit}
              />
            )}
          />
        </Grid>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="tradeInValue"
            label="Trade In Value"
            error={!!errors.loanRequirements?.tradeInValue}
            errorMessage={errors.loanRequirements?.tradeInValue?.message}
            renderField={() => (
              <CurrencyField
                fullWidth
                placeholder="0"
                id="tradeInValue"
                {...register('loanRequirements.tradeInValue')}
                error={!!errors.loanRequirements?.tradeInValue}
              />
            )}
          />
        </Grid>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="payoutAmount"
            label="Payout Amount"
            error={!!errors.loanRequirements?.payoutAmount}
            errorMessage={errors.loanRequirements?.payoutAmount?.message}
            renderField={() => (
              <CurrencyField
                fullWidth
                id="payoutAmount"
                placeholder="0"
                {...register('loanRequirements.payoutAmount')}
                error={!!errors.loanRequirements?.payoutAmount}
              />
            )}
          />
        </Grid>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="requiredLoanAmount"
            label="Required Loan Amount"
            error={!!errors.loanRequirements?.requiredLoanAmount}
            errorMessage={errors.loanRequirements?.requiredLoanAmount?.message}
            renderField={() => (
              <CurrencyField
                fullWidth
                id="requiredLoanAmount"
                value={requiredLoanAmount}
                error={!!errors.loanRequirements?.requiredLoanAmount}
                disabled
                sx={{
                  '& .Mui-disabled': {
                    background: grey[200],
                  },
                }}
              />
            )}
          />
        </Grid>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="preferredLoanTerm"
            label="Preferred Loan Term"
            error={!!errors.loanRequirements?.preferredLoanTerm}
            errorMessage={errors.loanRequirements?.preferredLoanTerm?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="loanRequirements.preferredLoanTerm"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id="preferredLoanTerm"
                    onChange={(_, data) => onChange(data?.value)}
                    value={LoanTermOptions.find((o) => o.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={LoanTermOptions}
                    renderInput={(params) => <TextField {...params} {...field} error={error} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </Grid>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="balloonMethod"
            label="Balloon Method"
            error={!!errors.loanRequirements?.balloonMethod}
            errorMessage={errors.loanRequirements?.balloonMethod?.message}
            renderField={() => (
              <Controller
                control={control}
                name="loanRequirements.balloonMethod"
                render={({ field }) => (
                  <ToggleButtonGroup fullWidth {...field} exclusive id="balloonMethod">
                    <ToggleButton sx={{ flexGrow: 1 }} value={'$'}>
                      $
                    </ToggleButton>
                    <ToggleButton
                      sx={{ flexGrow: 1 }}
                      value={'%'}
                      onClick={() => setValue('loanRequirements.balloon', '')}
                    >
                      %
                    </ToggleButton>
                  </ToggleButtonGroup>
                )}
              />
            )}
          />
        </Grid>
        <Grid item sm={6}>
          <FieldWrapper
            fieldId="balloon"
            label="Balloon"
            error={!!errors.loanRequirements?.balloon}
            errorMessage={errors.loanRequirements?.balloon?.message}
            renderField={() =>
              balloonMethod === '$' ? (
                <CurrencyField
                  fullWidth
                  id="balloon"
                  placeholder="0"
                  currencyOptions={{ precision: 0 }}
                  {...register('loanRequirements.balloon')}
                  error={!!errors.loanRequirements?.balloon}
                />
              ) : (
                <MaskedTextField
                  fullWidth
                  id="balloon"
                  maskOptions={maskitoNumberOptionsGenerator({ min: 0, max: 100, precision: 0 })}
                  ptRegister={register('loanRequirements.balloon')}
                  name={'loanRequirements.balloon'}
                  error={!!errors.loanRequirements?.balloon}
                  InputProps={{
                    endAdornment: <InputAdornment position={'end'}>%</InputAdornment>,
                    inputProps: { style: { textAlign: 'right' } },
                  }}
                />
              )
            }
          />
        </Grid>
        {getValues('type') === 'business' && (
          <Grid item sm={6}>
            <FieldWrapper
              fieldId="paymentTerms"
              label="Payment Terms"
              error={!!commercialErrors?.paymentTerms}
              errorMessage={commercialErrors?.paymentTerms?.message}
              renderField={() => (
                <Controller
                  control={control}
                  name="loanRequirements.paymentTerms"
                  render={({ field }) => (
                    <ToggleButtonGroup fullWidth {...field} exclusive id="paymentTerms">
                      <ToggleButton sx={{ flexGrow: 1 }} value={NodifiEnumValuesPaymentTerm.InArrears}>
                        {NodifiEnumValuesPaymentTerm.InArrears}
                      </ToggleButton>
                      <ToggleButton sx={{ flexGrow: 1 }} value={NodifiEnumValuesPaymentTerm.InAdvance}>
                        {NodifiEnumValuesPaymentTerm.InAdvance}
                      </ToggleButton>
                    </ToggleButtonGroup>
                  )}
                />
              )}
            />
          </Grid>
        )}
      </Grid>
    </>
  );
};
