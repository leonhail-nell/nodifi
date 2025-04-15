import { maskitoParseNumber } from '@maskito/kit';
import { Autocomplete, TextField, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { NodifiEnumValuesPaymentTerm } from '@nodifi/types';
import { useCallback, useEffect, useMemo } from 'react';
import { Controller, FieldErrorsImpl, useFormContext } from 'react-hook-form';
import { LoanTermOptions, MAX_QUOTABLE_VALUE } from '../../constants';
import { LoanRequirementsCommercialFormSchemaType, QuoteFormSchemaType } from '../../schemas';
import { transformNumberToCurrency } from '../../utils';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';

export const LoanRequirementsForm = () => {
  const {
    formState: { errors },
    getValues,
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
    <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
      <FieldWrapper
        fieldId="purchasePrice"
        label="Purchase Price"
        error={!!errors.loanRequirements?.purchasePrice}
        errorMessage={errors.loanRequirements?.purchasePrice?.message}
        renderField={(error) => (
          <CurrencyField
            fullWidth
            id="purchasePrice"
            error={error}
            placeholder={'0'}
            control={control}
            name={'loanRequirements.purchasePrice'}
            maxValue={MAX_QUOTABLE_VALUE}
          />
        )}
      />

      <FieldWrapper
        fieldId="cashDeposit"
        label="Cash Deposit"
        error={!!errors.loanRequirements?.cashDeposit}
        errorMessage={errors.loanRequirements?.cashDeposit?.message}
        renderField={(error) => (
          <CurrencyField
            fullWidth
            id="cashDeposit"
            name={'loanRequirements.cashDeposit'}
            control={control}
            error={error}
            placeholder={'0'}
            maxValue={MAX_QUOTABLE_VALUE}
          />
        )}
      />

      <FieldWrapper
        fieldId="tradeInValue"
        label="Trade In Value"
        error={!!errors.loanRequirements?.tradeInValue}
        errorMessage={errors.loanRequirements?.tradeInValue?.message}
        renderField={(error) => (
          <CurrencyField
            fullWidth
            id="tradeInValue"
            control={control}
            name={'loanRequirements.tradeInValue'}
            error={error}
            placeholder={'0'}
            maxValue={MAX_QUOTABLE_VALUE}
          />
        )}
      />

      <FieldWrapper
        fieldId="payoutAmount"
        label="Payout Amount"
        error={!!errors.loanRequirements?.payoutAmount}
        errorMessage={errors.loanRequirements?.payoutAmount?.message}
        renderField={(error) => (
          <CurrencyField
            fullWidth
            control={control}
            name={'loanRequirements.payoutAmount'}
            id="payoutAmount"
            error={error}
            placeholder={'0'}
            maxValue={MAX_QUOTABLE_VALUE}
          />
        )}
      />

      <FieldWrapper
        fieldId="requiredLoanAmount"
        label="Required Loan Amount"
        error={!!errors.loanRequirements?.requiredLoanAmount}
        errorMessage={errors.loanRequirements?.requiredLoanAmount?.message}
        renderField={(error) => (
          <CurrencyField
            fullWidth
            control={control}
            name={'loanRequirements.requiredLoanAmount'}
            id="requiredLoanAmount"
            value={requiredLoanAmount}
            error={error}
            decimalScale={2}
            maxValue={MAX_QUOTABLE_VALUE}
            disabled
          />
        )}
      />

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
                <ToggleButton sx={{ flexGrow: 1 }} value={'%'} onClick={() => setValue('loanRequirements.balloon', '')}>
                  %
                </ToggleButton>
              </ToggleButtonGroup>
            )}
          />
        )}
      />

      <FieldWrapper
        fieldId="balloon"
        label="Balloon"
        error={!!errors.loanRequirements?.balloon}
        errorMessage={errors.loanRequirements?.balloon?.message}
        renderField={(error) =>
          balloonMethod === '$' ? (
            <CurrencyField
              fullWidth
              id="balloon"
              control={control}
              name={'loanRequirements.balloon'}
              placeholder={'0'}
              error={error}
              maxValue={MAX_QUOTABLE_VALUE}
            />
          ) : (
            <PercentageField
              fullWidth
              id="balloon"
              control={control}
              name={'loanRequirements.balloon'}
              placeholder={'0'}
              error={error}
            />
          )
        }
      />

      {getValues('type') === 'business' && (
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
      )}
    </LayoutGrid>
  );
};
