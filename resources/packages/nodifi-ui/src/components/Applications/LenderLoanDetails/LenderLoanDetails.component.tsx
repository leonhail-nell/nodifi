import { CurrencyField, FieldWrapper, LayoutGrid, PercentageField } from '@/components';
import { PaymentTermOptions, frequencyOptions, loanReasonOptions, termOptions } from '@/constants';
import { EditLoanSpecificDetailsSchemaType } from '@/schemas';
import { EnumsApplicationsProductType } from '@/types/enums';
import { Autocomplete, Stack, TextField } from '@mui/material';
import { useMemo } from 'react';
import { Control, Controller, UseFormRegister, UseFormWatch, useFormState } from 'react-hook-form';

type LenderLoanDetailsProps = {
  control: Control<EditLoanSpecificDetailsSchemaType>;
  lenders?: App.Data.LenderData[];
  register: UseFormRegister<EditLoanSpecificDetailsSchemaType>;
  watch: UseFormWatch<EditLoanSpecificDetailsSchemaType>;
};

export const LenderLoanDetails = ({ control, lenders, register, watch }: LenderLoanDetailsProps) => {
  const { errors } = useFormState({ control });

  const productType = watch('productType');

  const showPersonalLoanReason = useMemo(
    () => productType === EnumsApplicationsProductType.PersonalLoan,
    [productType]
  );

  const showBalloon = useMemo(
    () =>
      productType !== EnumsApplicationsProductType.PersonalLoan &&
      productType !== EnumsApplicationsProductType.BusinessFunding,
    [productType]
  );

  return (
    <Stack spacing={2}>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, lg: 4 }}>
        <FieldWrapper
          fieldId={'lender'}
          label={'Lender'}
          error={!!errors.lender}
          errorMessage={errors.lender?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'lender'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, data) => {
                    onChange(data?.id?.toString() ?? null);
                  }}
                  getOptionLabel={(option) => option.name}
                  value={lenders?.find((lender) => String(lender.id) === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.id === value?.id}
                  options={lenders ?? []}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'otherLenderName'}
          label={'Other Lender Name'}
          error={!!errors.otherLenderName}
          errorMessage={errors.otherLenderName?.message}
          renderField={(error) => <TextField id={'otherLenderName'} error={error} {...register('otherLenderName')} />}
        />

        <FieldWrapper
          fieldId={'loanReference'}
          label={'Loan Reference'}
          error={!!errors.loanReference}
          errorMessage={errors.loanReference?.message}
          renderField={(error) => <TextField id={'loanReference'} error={error} {...register('loanReference')} />}
        />

        <FieldWrapper
          fieldId={'loanTerm'}
          label={'Loan Term'}
          error={!!errors.loanTerm}
          errorMessage={errors.loanTerm?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'loanTerm'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, data) => {
                    onChange(data?.value ?? null);
                  }}
                  value={termOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value?.value}
                  options={termOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        {showBalloon && (
          <FieldWrapper
            fieldId={'balloon'}
            label={'Balloon'}
            error={!!errors.balloon}
            errorMessage={errors.balloon?.message}
            renderField={(error, id) => (
              <CurrencyField
                id={id}
                control={control}
                name={'balloon'}
                error={error}
                decimalScale={2}
                placeholder={'0.00'}
              />
            )}
          />
        )}

        <FieldWrapper
          fieldId={'loanRate'}
          label={'Loan Rate'}
          error={!!errors.loanRate}
          errorMessage={errors.loanRate?.message}
          renderField={(error, id) => <PercentageField id={id} control={control} name={'loanRate'} error={error} />}
        />

        <FieldWrapper
          fieldId={'baseRate'}
          label={'Base Rate'}
          error={!!errors.baseRate}
          errorMessage={errors.baseRate?.message}
          renderField={(error, id) => <PercentageField id={id} control={control} name={'baseRate'} error={error} />}
        />

        <FieldWrapper
          fieldId={'brokerageIncGST'}
          label={'Brokerage Inc GST'}
          error={!!errors.brokerage}
          errorMessage={errors.brokerage?.message}
          renderField={(error, id) => (
            <CurrencyField
              id={id}
              control={control}
              name={'brokerage'}
              error={error}
              decimalScale={2}
              placeholder={'0.00'}
            />
          )}
        />

        <FieldWrapper
          fieldId={'paymentFrequency'}
          label={'Payment Frequency'}
          error={!!errors.paymentFrequency}
          errorMessage={errors.paymentFrequency?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'paymentFrequency'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, data) => {
                    onChange(data?.value ?? null);
                  }}
                  value={frequencyOptions.find((option) => option.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value?.value}
                  options={frequencyOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'paymentTerms'}
          label={'Payment Terms'}
          error={!!errors.paymentTerms}
          errorMessage={errors.paymentTerms?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'paymentTerms'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, data) => {
                    onChange(data?.value ?? null);
                  }}
                  value={PaymentTermOptions?.find((option) => option.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value?.value}
                  options={PaymentTermOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'monthlyPayment'}
          label={'Monthly Payment (inc AKF)'}
          error={!!errors.monthlyRepayment}
          errorMessage={errors.monthlyRepayment?.message}
          renderField={(error, id) => (
            <CurrencyField
              id={id}
              control={control}
              name={'monthlyRepayment'}
              error={error}
              decimalScale={2}
              placeholder={'0.00'}
            />
          )}
        />

        {showPersonalLoanReason && (
          <FieldWrapper
            fieldId={'personalLoanReason'}
            label={'Personal Loan Reason'}
            error={!!errors.feeRequirements?.personalLoanReason}
            errorMessage={errors.feeRequirements?.personalLoanReason?.message}
            renderField={(error, id) => (
              <Controller
                control={control}
                name={'feeRequirements.personalLoanReason'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={id}
                    onChange={(_, data) => {
                      onChange(data?.value ?? null);
                    }}
                    value={loanReasonOptions?.find((option) => option.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value?.value}
                    options={loanReasonOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        )}
      </LayoutGrid>
    </Stack>
  );
};
