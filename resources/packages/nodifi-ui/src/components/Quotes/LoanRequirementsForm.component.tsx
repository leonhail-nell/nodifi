import { Autocomplete, TextField, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { EnumsFinancialMethod, NodifiEnumValuesPaymentTerm } from '@nodifi/types';
import { transformNumberToCurrency } from '@nodifi/utils';
import { useCallback, useEffect, useMemo } from 'react';
import { Control, Controller, FieldErrorsImpl, UseFormSetValue, useFormState, useWatch } from 'react-hook-form';
import { LayoutContext, LoanTermOptions, MAX_QUOTABLE_VALUE, TypeOfLayoutContext } from '../../constants';
import { LoanRequirementsCommercialFormSchemaType, QuoteFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';

export const LoanRequirementsForm = ({
  layoutContext = LayoutContext.inline,
  isCommercial,
  control,
  setValue,
}: {
  layoutContext?: TypeOfLayoutContext;
  isCommercial: boolean;
  control: Control<QuoteFormSchemaType>;
  setValue: UseFormSetValue<QuoteFormSchemaType>;
}) => {
  const { errors } = useFormState({ control });
  const [balloonMethod, purchasePrice, payoutAmount, tradeInValue, cashDeposit] = useWatch({
    control,
    name: [
      'loanRequirements.balloon.method',
      'loanRequirements.purchasePrice',
      'loanRequirements.payoutAmount',
      'loanRequirements.tradeInValue',
      'loanRequirements.cashDeposit',
    ],
  });

  const isDrawerContext = useMemo(() => layoutContext === LayoutContext.drawer, [layoutContext]);
  const commercialErrors = errors.loanRequirements as FieldErrorsImpl<LoanRequirementsCommercialFormSchemaType>;

  const requiredLoanAmount = useMemo(
    () => Number(purchasePrice) - Number(cashDeposit) - Number(tradeInValue) + Number(payoutAmount),
    [purchasePrice, cashDeposit, tradeInValue, payoutAmount]
  );

  const handleClickBalloonMethod = useCallback(() => {
    setValue('loanRequirements.balloon.amount', '');
    setValue('loanRequirements.balloon.percentage', '');
  }, [setValue]);

  const handleChangePercentage = useCallback(
    (percentage: string) => {
      const amount = requiredLoanAmount * (Number(percentage) / 100);
      setValue('loanRequirements.balloon.amount', amount.toFixed(2).toString());
    },
    [requiredLoanAmount, setValue]
  );

  useEffect(() => {
    setValue('loanRequirements.requiredLoanAmount', transformNumberToCurrency(requiredLoanAmount, { min: -Infinity }), {
      shouldValidate: true,
    });
  }, [requiredLoanAmount, setValue]);

  return (
    <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6, lg: isDrawerContext ? 4 : 6 }}>
      <FieldWrapper
        fieldId={'purchasePrice'}
        label={'Purchase Price'}
        error={!!errors.loanRequirements?.purchasePrice}
        errorMessage={errors.loanRequirements?.purchasePrice?.message}
        renderField={(error) => (
          <CurrencyField
            fullWidth
            id={'purchasePrice'}
            error={error}
            placeholder={'0'}
            control={control}
            name={'loanRequirements.purchasePrice'}
            maxValue={MAX_QUOTABLE_VALUE}
          />
        )}
      />

      <FieldWrapper
        fieldId={'cashDeposit'}
        label={'Cash Deposit'}
        error={!!errors.loanRequirements?.cashDeposit}
        errorMessage={errors.loanRequirements?.cashDeposit?.message}
        renderField={(error) => (
          <CurrencyField
            fullWidth
            id={'cashDeposit'}
            name={'loanRequirements.cashDeposit'}
            control={control}
            error={error}
            placeholder={'0'}
            maxValue={MAX_QUOTABLE_VALUE}
          />
        )}
      />

      <FieldWrapper
        fieldId={'tradeInValue'}
        label={'Trade In Value'}
        error={!!errors.loanRequirements?.tradeInValue}
        errorMessage={errors.loanRequirements?.tradeInValue?.message}
        renderField={(error) => (
          <CurrencyField
            fullWidth
            id={'tradeInValue'}
            control={control}
            name={'loanRequirements.tradeInValue'}
            error={error}
            placeholder={'0'}
            maxValue={MAX_QUOTABLE_VALUE}
          />
        )}
      />

      <FieldWrapper
        fieldId={'payoutAmount'}
        label={'Payout Amount'}
        error={!!errors.loanRequirements?.payoutAmount}
        errorMessage={errors.loanRequirements?.payoutAmount?.message}
        renderField={(error) => (
          <CurrencyField
            fullWidth
            control={control}
            name={'loanRequirements.payoutAmount'}
            id={'payoutAmount'}
            error={error}
            placeholder={'0'}
            maxValue={MAX_QUOTABLE_VALUE}
          />
        )}
      />

      <FieldWrapper
        fieldId={'requiredLoanAmount'}
        label={'Required Loan Amount'}
        error={!!errors.loanRequirements?.requiredLoanAmount}
        errorMessage={errors.loanRequirements?.requiredLoanAmount?.message}
        renderField={(error) => (
          <CurrencyField
            fullWidth
            control={control}
            name={'loanRequirements.requiredLoanAmount'}
            id={'requiredLoanAmount'}
            value={requiredLoanAmount}
            error={error}
            decimalScale={2}
            maxValue={MAX_QUOTABLE_VALUE}
            disabled
          />
        )}
      />

      <FieldWrapper
        fieldId={'preferredLoanTerm'}
        label={'Preferred Loan Term'}
        error={!!errors.loanRequirements?.preferredLoanTerm}
        errorMessage={errors.loanRequirements?.preferredLoanTerm?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name={'loanRequirements.preferredLoanTerm'}
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id={'preferredLoanTerm'}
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
        fieldId={'balloonMethod'}
        label={'Balloon Method'}
        error={!!errors.loanRequirements?.balloon?.method}
        errorMessage={errors.loanRequirements?.balloon?.method?.message}
        renderField={() => (
          <Controller
            control={control}
            name={'loanRequirements.balloon.method'}
            render={({ field }) => (
              <ToggleButtonGroup fullWidth {...field} exclusive id={'balloonMethod'}>
                <ToggleButton sx={{ flexGrow: 1 }} value={EnumsFinancialMethod.Dollar}>
                  {EnumsFinancialMethod.Dollar}
                </ToggleButton>
                <ToggleButton
                  sx={{ flexGrow: 1 }}
                  value={EnumsFinancialMethod.Percentage}
                  onClick={handleClickBalloonMethod}
                >
                  {EnumsFinancialMethod.Percentage}
                </ToggleButton>
              </ToggleButtonGroup>
            )}
          />
        )}
      />

      {balloonMethod === EnumsFinancialMethod.Percentage ? (
        <FieldWrapper
          fieldId={'balloon'}
          label={'Balloon'}
          error={!!errors.loanRequirements?.balloon?.percentage}
          errorMessage={errors.loanRequirements?.balloon?.percentage?.message}
          renderField={(error) => (
            <PercentageField
              fullWidth
              id={'balloon'}
              control={control}
              onChange={handleChangePercentage}
              name={'loanRequirements.balloon.percentage'}
              placeholder={'0'}
              error={error}
            />
          )}
        />
      ) : (
        <FieldWrapper
          fieldId={'balloon'}
          label={'Balloon'}
          error={!!errors.loanRequirements?.balloon?.amount}
          errorMessage={errors.loanRequirements?.balloon?.amount?.message}
          renderField={(error) => (
            <CurrencyField
              fullWidth
              id={'balloon'}
              control={control}
              name={'loanRequirements.balloon.amount'}
              placeholder={'0'}
              error={error}
              maxValue={MAX_QUOTABLE_VALUE}
            />
          )}
        />
      )}

      {isCommercial && (
        <FieldWrapper
          fieldId={'paymentTerms'}
          label={'Payment Terms'}
          error={!!commercialErrors?.paymentTerms}
          errorMessage={commercialErrors?.paymentTerms?.message}
          renderField={() => (
            <Controller
              control={control}
              name={'loanRequirements.paymentTerms'}
              render={({ field }) => (
                <ToggleButtonGroup fullWidth {...field} exclusive id={'paymentTerms'}>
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
