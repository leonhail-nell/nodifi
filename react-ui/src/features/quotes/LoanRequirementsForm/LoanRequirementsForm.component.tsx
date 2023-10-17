import { CurrencyField, FieldWrapper, MaskedTextField } from '@/components';
import { loanTermOptions } from '@/constants';
import { transformNumberToCurrency } from '@/utils/masks';
import { yupResolver } from '@hookform/resolvers/yup';
import { maskitoNumberOptionsGenerator, maskitoParseNumber } from '@maskito/kit';
import { Autocomplete, Grid, InputAdornment, TextField, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { grey } from '@mui/material/colors';
import { forwardRef, useCallback, useEffect, useImperativeHandle, useMemo } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { loanRequirementsFormDefaultValues, loanRequirementsFormSchema } from './LoanRequirementsForm.schema';
import { LoanRequirementsFormHandle, LoanRequirementsFormProps } from './LoanRequirementsForm.types';

export const LoanRequirementsForm = forwardRef<LoanRequirementsFormHandle, LoanRequirementsFormProps>((_props, ref) => {
  const {
    formState: { errors, isValid },
    register,
    getValues,
    trigger,
    control,
    setValue,
    watch,
  } = useForm({
    resolver: yupResolver(loanRequirementsFormSchema),
    defaultValues: loanRequirementsFormDefaultValues,
    mode: 'onChange',
  });
  useImperativeHandle(ref, () => ({
    isValid() {
      return isValid;
    },
    validate() {
      return trigger();
    },
    getValues() {
      return getValues();
    },
  }));

  const purchasePrice = watch('purchasePrice');
  const cashDeposit = watch('cashDeposit');
  const tradeInValue = watch('tradeInValue');
  const payoutAmount = watch('payoutAmount');
  const balloonMethod = watch('balloonMethod');

  const calculateRequiredLoanAmount = useCallback(
    (purchasePrice: number, cashDeposit: number, tradeInValue: number, payoutAmount: number) => {
      return purchasePrice - cashDeposit - tradeInValue + payoutAmount;
    },
    []
  );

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
    setValue('requiredLoanAmount', transformNumberToCurrency(requiredLoanAmount, { min: -Infinity }));
  }, [requiredLoanAmount, setValue]);

  useEffect(() => {
    setValue('balloon', '');
  }, [balloonMethod, setValue]);

  return (
    <Grid container spacing={2}>
      <Grid item sm={6}>
        <FieldWrapper
          fieldId="purchasePrice"
          label="Purchase Price"
          error={!!errors.purchasePrice}
          errorMessage={errors.purchasePrice?.message}
        >
          <CurrencyField fullWidth id="purchasePrice" {...register('purchasePrice')} error={!!errors.purchasePrice} />
        </FieldWrapper>
      </Grid>
      <Grid item sm={6}>
        <FieldWrapper
          fieldId="cashDeposit"
          label="Cash Deposit"
          error={!!errors.cashDeposit}
          errorMessage={errors.cashDeposit?.message}
        >
          <CurrencyField fullWidth id="cashDeposit" {...register('cashDeposit')} error={!!errors.cashDeposit} />
        </FieldWrapper>
      </Grid>
      <Grid item sm={6}>
        <FieldWrapper
          fieldId="tradeInValue"
          label="Trade In Value"
          error={!!errors.tradeInValue}
          errorMessage={errors.tradeInValue?.message}
        >
          <CurrencyField fullWidth id="tradeInValue" {...register('tradeInValue')} error={!!errors.tradeInValue} />
        </FieldWrapper>
      </Grid>
      <Grid item sm={6}>
        <FieldWrapper
          fieldId="payoutAmount"
          label="Payout Amount"
          error={!!errors.payoutAmount}
          errorMessage={errors.payoutAmount?.message}
        >
          <CurrencyField fullWidth id="payoutAmount" {...register('payoutAmount')} error={!!errors.payoutAmount} />
        </FieldWrapper>
      </Grid>
      <Grid item sm={6}>
        <FieldWrapper
          fieldId="requiredLoanAmount"
          label="Required Loan Amount"
          error={!!errors.requiredLoanAmount}
          errorMessage={errors.requiredLoanAmount?.message}
        >
          <CurrencyField
            fullWidth
            id="requiredLoanAmount"
            {...register('requiredLoanAmount')}
            error={!!errors.requiredLoanAmount}
            disabled
            sx={{
              '& .Mui-disabled': {
                background: grey[200],
              },
            }}
          />
        </FieldWrapper>
      </Grid>
      <Grid item sm={6}>
        <FieldWrapper
          fieldId="preferredLoanTerm"
          label="Preferred Loan Term"
          error={!!errors.preferredLoanTerm}
          errorMessage={errors.preferredLoanTerm?.message}
        >
          <Controller
            control={control}
            name="preferredLoanTerm"
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id="preferredLoanTerm"
                onChange={(_, data) => onChange(data?.value)}
                disableClearable
                value={loanTermOptions.find((o) => o.value === value)}
                isOptionEqualToValue={(option, value) => option.value === value.value}
                options={loanTermOptions}
                renderInput={(params) => <TextField {...params} {...field} inputRef={ref} />}
              />
            )}
          />
        </FieldWrapper>
      </Grid>
      <Grid item sm={6}>
        <FieldWrapper
          fieldId="balloonMethod"
          label="Balloon Method"
          error={!!errors.balloonMethod}
          errorMessage={errors.balloonMethod?.message}
        >
          <Controller
            control={control}
            name="balloonMethod"
            render={({ field }) => (
              <ToggleButtonGroup fullWidth {...field} exclusive id="balloonMethod">
                <ToggleButton sx={{ flexGrow: 1 }} value={'$'}>
                  $
                </ToggleButton>
                <ToggleButton sx={{ flexGrow: 1 }} value={'%'}>
                  %
                </ToggleButton>
              </ToggleButtonGroup>
            )}
          />
        </FieldWrapper>
      </Grid>
      <Grid item sm={6}>
        <FieldWrapper fieldId="balloon" label="Balloon" error={!!errors.balloon} errorMessage={errors.balloon?.message}>
          {balloonMethod === '$' ? (
            <CurrencyField
              fullWidth
              id="balloon"
              placeholder="0"
              currencyOptions={{ precision: 0 }}
              {...register('balloon')}
              error={!!errors.balloon}
            />
          ) : (
            <MaskedTextField
              fullWidth
              id="balloon"
              maskOptions={maskitoNumberOptionsGenerator({ min: 0, max: 100, precision: 0 })}
              ptRegister={register('balloon')}
              name={'balloon'}
              error={!!errors.balloon}
              InputProps={{
                endAdornment: <InputAdornment position={'end'}>%</InputAdornment>,
                inputProps: { style: { textAlign: 'right' } },
              }}
            />
          )}
        </FieldWrapper>
      </Grid>
    </Grid>
  );
});
