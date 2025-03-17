import {
  BaseDrawer,
  CurrencyField,
  FeesRequirements,
  FieldWrapper,
  KeyValue,
  LayoutGrid,
  LenderLoanDetails,
  LoanTermForm,
  TextEditorField,
} from '@/components';
import { LoanPaymentFrequencyOptions, Modal, ProductTypeOptions, productTypeOptionsForApplication } from '@/constants';
import { useApplication, useGetLoanSpecificDetails, useLenders, useModal, useUpdateLoanSpecificDetails } from '@/hooks';
import { useNotifications } from '@/providers';
import { EditLoanSpecificDetailsSchemaType, editLoanSpecificDetailsSchema } from '@/schemas';
import {
  CalculatorsStructuredPaymentsEnumsPaymentFrequency,
  EnumsApplicationsProductType,
  NodifiEnumValuesFrequency,
  TypeOfEnumsApplicationsProductType,
} from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Box, CircularProgress, Divider, Stack, TextField, Typography } from '@mui/material';
import { ReactNode, useCallback, useMemo } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

const LoanDetailsSection = ({
  title,
  children,
  subtitle,
}: {
  title: string;
  children: ReactNode;
  subtitle?: string;
}) => {
  return (
    <>
      <Stack direction={{ xs: 'column', xl: 'row' }} spacing={2}>
        <Box minWidth={300}>
          <Typography variant="h4">{title}</Typography>
          {subtitle && <Typography variant={'small'}>{subtitle}</Typography>}
        </Box>

        <Box flex={1}>{children}</Box>
      </Stack>

      <Divider />
    </>
  );
};

interface EditLoanDetailsDrawerProps {
  applicationGuid?: string;
  onSave?: () => void;
  onClose?: () => void;
}

export const EditLoanDetailsDrawer = ({ applicationGuid, onSave, onClose }: EditLoanDetailsDrawerProps) => {
  const { application: applicationGuidFromParams } = useParams();
  const application = useMemo(
    () => applicationGuidFromParams ?? applicationGuid,
    [applicationGuidFromParams, applicationGuid]
  );
  const {
    data: applicationData,
    isSuccess: isApplicationSuccess,
    isLoading: isApplicationLoading,
  } = useApplication(application);
  const { data: lenders } = useLenders({ includeOther: true });
  const {
    data: loanDetails,
    isSuccess,
    isLoading,
  } = useGetLoanSpecificDetails(application, { useErrorBoundary: true });
  const { mutate: updateLoanDetails, isLoading: updatingLoanDetails } = useUpdateLoanSpecificDetails();
  const { addNotification } = useNotifications();

  const {
    control,
    formState: { errors },
    handleSubmit,
    register,
    reset,
    watch,
    setValue,
    resetField,
  } = useForm<EditLoanSpecificDetailsSchemaType>({
    resolver: zodResolver(editLoanSpecificDetailsSchema),
    mode: 'onBlur',
    defaultValues: {
      productType: null,
      requiredLoanAmount: '',
      lender: '',
      otherLenderName: '',
      loanReference: '',
      balloon: '',
      loanRate: '',
      baseRate: '',
      brokerage: '',
      paymentTerms: null,
      monthlyAccountFees: '',
      monthlyRepayment: '',
      lenderNotes: '',
      paymentFrequency: CalculatorsStructuredPaymentsEnumsPaymentFrequency.Monthly,
      paymentTerm: '',
      settlementDate: null,
      maturityDate: null,
      feeRequirements: {
        saleType: null,
        personalLoanReason: null,
        originationFee: '',
        originationFeeFinanced: false,
        lenderRebate: '',
        establishmentFee: '',
        establishmentFeeFinanced: false,
        riskFee: '',
        riskFeeFinanced: false,
        ppsrFee: '',
        ppsrFeeFinanced: false,
        otherBankFees: '',
        otherBankFeesFinanced: false,
        totalFinancedFees: '',
        totalUpfrontFees: '',
      },
    },
    ...(isSuccess && {
      values: {
        productType: loanDetails.productType,
        requiredLoanAmount: loanDetails?.lenderDetailsData.requiredAmount?.value,
        lender: loanDetails?.lenderDetailsData.lender?.id.toString() ?? '',
        otherLenderName: loanDetails?.lenderDetailsData.otherLenderName ?? '',
        loanReference: loanDetails?.lenderDetailsData.loanReference ?? '',
        balloon: loanDetails?.lenderDetailsData.balloon?.value ?? '',
        loanRate: loanDetails?.lenderDetailsData.loanRate?.toString() ?? '',
        baseRate: loanDetails?.lenderDetailsData.baseRate?.toString() ?? '',
        brokerage: loanDetails?.lenderDetailsData.brokerageIncGst?.value ?? '',
        paymentTerms: loanDetails?.lenderDetailsData.paymentTerms,
        monthlyAccountFees: loanDetails?.lenderDetailsData.monthlyAccountKeepingFee?.value ?? '',
        monthlyRepayment: loanDetails?.lenderDetailsData.monthlyRepayment?.value ?? '',
        lenderNotes: loanDetails?.lenderDetailsData.lenderNotes ?? '',
        paymentFrequency:
          loanDetails.lenderDetailsData.paymentFrequency ?? CalculatorsStructuredPaymentsEnumsPaymentFrequency.Monthly,
        paymentTerm: String(loanDetails.lenderDetailsData.paymentTerm ?? ''),
        settlementDate: loanDetails.settlementDate ? new Date(loanDetails.settlementDate) : null,
        maturityDate: null,
        feeRequirements: {
          saleType: loanDetails?.fundingRequirementsData?.saleType ?? null,
          personalLoanReason: loanDetails?.lenderDetailsData.personalLoanReason ?? null,
          originationFee: loanDetails?.fundingInsuranceData.originationFee?.value ?? '',
          originationFeeFinanced: loanDetails?.fundingInsuranceData.originationFeeFinanced,
          lenderRebate: loanDetails?.fundingInsuranceData.lenderRebate?.value ?? '',
          establishmentFee: loanDetails?.fundingInsuranceData.establishmentFee?.value ?? '',
          establishmentFeeFinanced: loanDetails?.fundingInsuranceData.establishmentFeeFinanced,
          riskFee: loanDetails?.fundingInsuranceData.riskFee?.value ?? '',
          riskFeeFinanced: loanDetails?.fundingInsuranceData.riskFeeFinanced,
          ppsrFee: loanDetails?.fundingInsuranceData.ppsrFee?.value ?? '',
          ppsrFeeFinanced: loanDetails?.fundingInsuranceData.ppsrFeeFinanced,
          otherBankFees: loanDetails?.fundingInsuranceData.otherBankFees?.value ?? '',
          otherBankFeesFinanced: loanDetails?.fundingInsuranceData.otherBankFeesFinanced,
          totalFinancedFees: loanDetails?.fundingInsuranceData.totalFinancedFees?.value ?? '',
          totalUpfrontFees: loanDetails?.fundingInsuranceData.totalUpfrontFees?.value ?? '',
        },
      },
    }),
  });

  const productType = watch('productType');
  const paymentFrequency = watch('paymentFrequency');

  const [, close, isOpen] = useModal(Modal.EditLoanDetailsDrawer);

  const handleClose = useCallback(() => {
    onClose?.();
    reset();
    close();
  }, [close, reset, onClose]);

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        updateLoanDetails(
          {
            application,
            data,
          },
          {
            onSuccess: () => {
              onSave?.();
              addNotification({
                title: 'Loan details updated',
                severity: 'success',
              });
              handleClose();
            },
            onError: () => {
              addNotification({
                title: 'Failed to update loan details',
                severity: 'error',
              });
              handleClose();
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, handleClose, updateLoanDetails, application, addNotification, onSave]);

  const showAmountRequired = useMemo(
    () =>
      productType === EnumsApplicationsProductType.PersonalLoan ||
      productType === EnumsApplicationsProductType.BusinessFunding ||
      productType === EnumsApplicationsProductType.InsurancePremiumFunding,
    [productType]
  );

  const updateFrequencyFromType = useCallback(
    (type: TypeOfEnumsApplicationsProductType) => {
      const isFrequencyInvalid =
        type &&
        !LoanPaymentFrequencyOptions(type)
          .map((o) => o.value)
          .includes(paymentFrequency);

      if (isFrequencyInvalid) {
        setValue('paymentFrequency', LoanPaymentFrequencyOptions(type)[0]?.value ?? NodifiEnumValuesFrequency.Monthly);
      }
    },
    [paymentFrequency, setValue]
  );

  return (
    <BaseDrawer
      open={isOpen}
      title={'Edit Loan Specific Details'}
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
          loading: updatingLoanDetails,
        },
      }}
      PaperProps={{
        sx: {
          overflow: 'hidden',
          width: { xs: '100%', sm: '95%', md: '90%', lg: '90%', xl: '90%' },
        },
      }}
    >
      {(isLoading || isApplicationLoading) && (
        <CircularProgress size={32} sx={{ position: 'sticky', top: '50%', left: '50%' }} />
      )}
      {isSuccess && isApplicationSuccess && (
        <>
          <Stack spacing={2}>
            <LoanDetailsSection title="Product">
              <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6, lg: 4 }} alignItems={'center'}>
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
                            updateFrequencyFromType(data?.value);
                            onChange(data?.value);
                          }}
                          value={ProductTypeOptions.find((o) => o.value === value)}
                          isOptionEqualToValue={(option, value) => option.value === value.value}
                          options={productTypeOptionsForApplication(
                            applicationData?.applicationFormType,
                            applicationData?.isCommercial
                          )}
                          renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                        />
                      )}
                    />
                  )}
                />
              </LayoutGrid>
            </LoanDetailsSection>

            <LoanDetailsSection title="Term">
              <LoanTermForm control={control} isClosed={applicationData.closed} />
            </LoanDetailsSection>

            <LoanDetailsSection title="Loan Details">
              <Stack spacing={2}>
                <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6, lg: 4 }} alignItems={'center'}>
                  {showAmountRequired ? (
                    <FieldWrapper
                      fieldId={'requiredLoanAmount'}
                      label={'Amount Required'}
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
                  ) : (
                    <KeyValue
                      keyText={'Required Amount'}
                      valueText={loanDetails?.lenderDetailsData.requiredAmount?.currency}
                    />
                  )}
                  <KeyValue
                    keyText={'Total Amount Financed'}
                    valueText={loanDetails?.lenderDetailsData.totalAmountFinanced?.currency}
                  />
                </LayoutGrid>

                <Divider />

                <LenderLoanDetails control={control} lenders={lenders} register={register} watch={watch} />
              </Stack>
            </LoanDetailsSection>

            <LoanDetailsSection title="Fees and Requirements" subtitle="All fees are inclusive of GST">
              <Stack spacing={2}>
                <LayoutGrid columns={12} alignItems={'center'}>
                  <FeesRequirements control={control} watch={watch} setValue={setValue} resetField={resetField} />
                </LayoutGrid>
              </Stack>
            </LoanDetailsSection>

            <LoanDetailsSection title="Lender Submission Notes">
              <Stack spacing={2}>
                <FieldWrapper
                  fieldId={'lenderNotes'}
                  error={!!errors.lenderNotes}
                  errorMessage={errors.lenderNotes?.message}
                  renderField={(error) => (
                    <Controller
                      control={control}
                      name={'lenderNotes'}
                      render={({ field: { onChange, onBlur, ref, ...field } }) => (
                        <TextEditorField
                          {...field}
                          ref={ref}
                          error={error}
                          editable={true}
                          onChange={onChange}
                          onBlur={onBlur}
                          sx={(theme) => ({
                            minHeight: theme.spacing(25),
                          })}
                        />
                      )}
                    />
                  )}
                />
              </Stack>
            </LoanDetailsSection>
          </Stack>
        </>
      )}
    </BaseDrawer>
  );
};
