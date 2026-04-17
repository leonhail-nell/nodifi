import { Autocomplete, Stack, TextField } from '@mui/material';
import {
  EnumsApplicationsProductType,
  EnumsFinancialMethod,
  EnumsLenderSlug,
  EnumsRepaymentType,
  NodifiEnumValuesFrequency,
  TypeOfEnumsApplicationsProductType,
} from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import {
  Control,
  Controller,
  UseFormGetValues,
  UseFormRegister,
  UseFormSetValue,
  UseFormWatch,
  useFormState,
} from 'react-hook-form';
import {
  LoanPaymentFrequencyOptions,
  ProductTypeOptions,
  personalLoanReasonOptions,
  productTypeOptionsForApplication,
} from '../../constants';
import { useFeatureAccess } from '../../hooks/useFeatureAccess';
import { EditLoanSpecificDetailsSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

type LenderLoanDetailsProps = {
  control: Control<EditLoanSpecificDetailsSchemaType>;
  lenders?: App.Data.LenderData[];
  register: UseFormRegister<EditLoanSpecificDetailsSchemaType>;
  watch: UseFormWatch<EditLoanSpecificDetailsSchemaType>;
  getValues: UseFormGetValues<EditLoanSpecificDetailsSchemaType>;
  setValue: UseFormSetValue<EditLoanSpecificDetailsSchemaType>;
  application?: App.Data.Applications.ApplicationData;
};

export const LenderLoanDetails = ({
  control,
  lenders,
  register,
  watch,
  getValues,
  setValue,
  application,
}: LenderLoanDetailsProps) => {
  const { errors } = useFormState({ control });
  const { isAccessible } = useFeatureAccess();

  const productType = watch('productType');

  const selectedLender = watch('lender');

  const showPersonalLoanReason = useMemo(
    () => productType === EnumsApplicationsProductType.PersonalLoan,
    [productType]
  );

  const isOtherLender = useMemo(
    () => lenders?.find((lender) => String(lender.id) === selectedLender)?.slug === EnumsLenderSlug.Other,
    [lenders, selectedLender]
  );

  const handleProductTypeChanged = useCallback(
    (productType?: TypeOfEnumsApplicationsProductType) => {
      const frequency = getValues('paymentFrequency');

      if (productType && !LoanPaymentFrequencyOptions(productType).find((o) => o.value === frequency)) {
        setValue(
          'paymentFrequency',
          LoanPaymentFrequencyOptions(productType)[0]?.value ?? NodifiEnumValuesFrequency.Monthly
        );
      }

      if (productType === EnumsApplicationsProductType.ChattelMortgageSSA) {
        setValue('gstFreeAmount', '');
        setValue('isGstExempt', false);
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('isFuelEfficient', false);
        setValue('structuredPayments', []);
      }

      if (productType === EnumsApplicationsProductType.ConsumerLoan) {
        setValue('gstFreeAmount', '');
        setValue('isGstExempt', false);
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('isFuelEfficient', false);
        setValue('structuredPayments', []);
      }

      if (productType === EnumsApplicationsProductType.PersonalLoan) {
        setValue('balloon.method', EnumsFinancialMethod.Dollar);
        setValue('balloon.amount', '');
        setValue('balloon.percentage', '');
        setValue('gstFreeAmount', '');
        setValue('isGstExempt', false);
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('isFuelEfficient', false);
        setValue('structuredPayments', []);
      }

      if (productType === EnumsApplicationsProductType.LeaseNovatedLease) {
        setValue('isGstExempt', false);
        setValue('structuredPayments', []);
      }

      if (productType === EnumsApplicationsProductType.RentalOperatingLease) {
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('isFuelEfficient', false);
        setValue('structuredPayments', []);
      }

      if (productType === EnumsApplicationsProductType.InsurancePremiumFunding) {
        setValue('gstFreeAmount', '');
        setValue('isGstExempt', false);
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('isFuelEfficient', false);
        setValue('structuredPayments', []);
      }

      if (productType === EnumsApplicationsProductType.BusinessFunding) {
        setValue('balloon.method', EnumsFinancialMethod.Dollar);
        setValue('balloon.amount', '');
        setValue('balloon.percentage', '');
        setValue('gstFreeAmount', '');
        setValue('isGstExempt', false);
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('isFuelEfficient', false);
        setValue('isRegularRepaymentAdjusted', true);
        setValue('isEffectiveRateAdjusted', true);
        setValue('structuredPayments', []);
      }

      if (productType === EnumsApplicationsProductType.InvestmentCommercialProperty) {
        setValue('repaymentType', EnumsRepaymentType.PrincipalAndInterest);
      }
    },
    [setValue, getValues]
  );

  return (
    <Stack spacing={2}>
      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, lg: 4 }}>
        <FieldWrapper
          fieldId={'productType'}
          label={'Product Type'}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'productType'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  disableClearable
                  onChange={(_, data) => {
                    handleProductTypeChanged(data?.value);
                    onChange(data?.value);
                  }}
                  value={ProductTypeOptions.find((o) => o.value === value)}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={productTypeOptionsForApplication(
                    application?.applicationFormType,
                    application?.isCommercial,
                    { commercialInvestmentEnabled: isAccessible('commercialInvestmentProduct') }
                  )}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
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
                    value={personalLoanReasonOptions?.find((option) => option.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value?.value}
                    options={personalLoanReasonOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        )}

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

        {isOtherLender && (
          <FieldWrapper
            fieldId={'otherLenderName'}
            label={'Other Lender Name'}
            error={!!errors.otherLenderName}
            errorMessage={errors.otherLenderName?.message}
            renderField={(error) => <TextField id={'otherLenderName'} error={error} {...register('otherLenderName')} />}
          />
        )}

        <FieldWrapper
          fieldId={'loanReference'}
          label={'Loan Reference'}
          error={!!errors.loanReference}
          errorMessage={errors.loanReference?.message}
          renderField={(error) => <TextField id={'loanReference'} error={error} {...register('loanReference')} />}
        />
      </LayoutGrid>
    </Stack>
  );
};
