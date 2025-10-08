import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, InputAdornment, Stack, TextField, Typography } from '@mui/material';
import { removeNonNumeric } from '@nodifi/utils';
import { useCallback } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { NumericFormat } from 'react-number-format';
import { useParams } from 'react-router-dom';
import { Modal, PaymentTermOptions } from '../../constants';
import { useGetBidSecondaryLender, useLenders, useModal, useUpdateBidSecondaryLender } from '../../hooks';
import { useNotifications } from '../../providers';
import { EditBidSecondaryLenderFormSchemaType, editBidSecondaryLenderFormSchema } from '../../schemas';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';

export const EditBidSecondaryLenderDrawer = () => {
  const { application } = useParams();
  const { data: lenders } = useLenders({ includeOther: false });
  const { data: secondaryLender, isSuccess } = useGetBidSecondaryLender(application, { useErrorBoundary: true });
  const { mutate: updateSecondaryLender, isLoading: updatingSecondaryLender } = useUpdateBidSecondaryLender();
  const { addNotification } = useNotifications();

  const {
    control,
    formState: { errors },
    handleSubmit,
    reset,
  } = useForm<EditBidSecondaryLenderFormSchemaType>({
    resolver: zodResolver(editBidSecondaryLenderFormSchema),
    mode: 'onBlur',
    defaultValues: {
      requiredLoanAmount: '',
      lender: null,
      loanTerm: null,
      balloon: '',
      customerRate: '',
      baseRate: '',
      brokerage: '',
      paymentTerms: null,
      monthlyAccountFees: '',
      monthlyRepayment: '',
      originationFee: '',
      establishmentFee: '',
      riskFee: '',
      ppsrFee: '',
    },
    ...(isSuccess && { values: secondaryLender }),
  });
  const [, close, isOpen] = useModal(Modal.EditBidSecondaryLenderDrawer);

  const handleClose = useCallback(() => {
    reset();
    close();
  }, [close, reset]);

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        updateSecondaryLender(
          {
            application,
            data,
          },
          {
            onSuccess: () => {
              addNotification({
                title: 'Secondary lender details updated',
                severity: 'success',
              });
              handleClose();
            },
            onError: () => {
              addNotification({
                title: 'Failed to update secondary lender details',
                severity: 'error',
              });
              handleClose();
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, handleClose, updateSecondaryLender, application, addNotification]);

  return (
    <BaseDrawer
      open={isOpen}
      title={'Edit Secondary Lender'}
      onClose={() => handleClose()}
      secondaryAction={{
        text: 'Cancel',
        onClick: () => handleClose(),
        buttonProps: {
          variant: 'light',
        },
      }}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          loading: updatingSecondaryLender,
        },
      }}
    >
      <Stack spacing={2}>
        <Stack spacing={2}>
          <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, xl: 4 }}>
            <FieldWrapper
              fieldId={'requiredLoanAmount'}
              label={'Required Amount'}
              error={!!errors.requiredLoanAmount}
              errorMessage={errors.requiredLoanAmount?.message}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'requiredLoanAmount'}
                  error={error}
                  decimalScale={2}
                  placeholder={'0.00'}
                />
              )}
            />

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
              fieldId={'loanTerm'}
              label={'Loan Term'}
              error={!!errors.loanTerm}
              errorMessage={errors.loanTerm?.message}
              renderField={() => (
                <Controller
                  control={control}
                  name={'loanTerm'}
                  render={({ field: { ref, onChange, ...rest } }) => (
                    <NumericFormat
                      customInput={TextField}
                      decimalScale={0}
                      allowNegative={false}
                      onChange={(e) => {
                        onChange(removeNonNumeric(e.target.value));
                      }}
                      InputProps={{
                        endAdornment: <InputAdornment position="end">Months</InputAdornment>,
                        inputProps: { style: { textAlign: 'right' } },
                        ref,
                      }}
                      {...rest}
                    />
                  )}
                />
              )}
            />

            {true && (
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
              fieldId={'customerRate'}
              label={'Customer Rate'}
              error={!!errors.customerRate}
              errorMessage={errors.customerRate?.message}
              renderField={(error, id) => (
                <PercentageField id={id} control={control} name={'customerRate'} error={error} />
              )}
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

            {true && (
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
            )}

            <FieldWrapper
              fieldId={'monthlyAccountFees'}
              label={'Monthly Account Keeping (AKF)'}
              error={!!errors.monthlyAccountFees}
              errorMessage={errors.monthlyAccountFees?.message}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'monthlyAccountFees'}
                  error={error}
                  decimalScale={2}
                  placeholder={'0.00'}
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
          </LayoutGrid>
        </Stack>

        <Stack spacing={2}>
          <Typography variant={'h6'}>Fees</Typography>

          <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, xl: 4 }}>
            <FieldWrapper
              fieldId={'originationFee'}
              label={'Origination Fee'}
              error={!!errors.originationFee}
              errorMessage={errors.originationFee?.message}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'originationFee'}
                  error={error}
                  decimalScale={2}
                  placeholder={'0.00'}
                />
              )}
            />

            <FieldWrapper
              fieldId={'establishmentFee'}
              label={'Establishment Fee'}
              error={!!errors.establishmentFee}
              errorMessage={errors.establishmentFee?.message}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'establishmentFee'}
                  error={error}
                  decimalScale={2}
                  placeholder={'0.00'}
                />
              )}
            />

            <FieldWrapper
              fieldId={'riskFee'}
              label={'Risk Fee'}
              error={!!errors.riskFee}
              errorMessage={errors.riskFee?.message}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'riskFee'}
                  error={error}
                  decimalScale={2}
                  placeholder={'0.00'}
                />
              )}
            />

            <FieldWrapper
              fieldId={'ppsrFee'}
              label={'PPSR Fee'}
              error={!!errors.ppsrFee}
              errorMessage={errors.ppsrFee?.message}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'ppsrFee'}
                  error={error}
                  decimalScale={2}
                  placeholder={'0.00'}
                />
              )}
            />
          </LayoutGrid>
        </Stack>
      </Stack>
    </BaseDrawer>
  );
};
