import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Box, CircularProgress, Divider, Stack, TextField, Typography } from '@mui/material';
import {
  CalculatorsStructuredPaymentsEnumsPaymentFrequency,
  EnablementEnumsBrokerageMethod,
  EnumsApplicationsProductType,
  EnumsFinancialMethod,
  NodifiEnumValuesApplicationStatus,
  NodifiEnumValuesFrequency,
  TypeOfEnumsApplicationsProductType,
} from '@nodifi/types';
import { ReactNode, useCallback, useMemo } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import {
  LoanPaymentFrequencyOptions,
  Modal,
  ProductTypeOptions,
  productTypeOptionsForApplication,
} from '../../../constants';
import {
  useApplication,
  useCalculatedLoanFields,
  useGetLoanSpecificDetails,
  useLenders,
  useModal,
  useUpdateLoanSpecificDetails,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { EditLoanSpecificDetailsSchemaType, editLoanSpecificDetailsSchema } from '../../../schemas';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';
import { BalloonForm } from '../BalloonForm.component';
import { FeesRequirements } from '../FeesRequirements/FeesRequirements.component';
import { LenderLoanDetails } from '../LenderLoanDetails.component';
import { LoanBrokerageForm } from '../LoanBrokerageForm.component';
import { LoanFundingForm } from '../LoanFundingForm.component';
import { LoanTermForm } from '../LoanTermForm.component';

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
    getValues,
    resetField,
  } = useForm<EditLoanSpecificDetailsSchemaType>({
    resolver: zodResolver(editLoanSpecificDetailsSchema),
    mode: 'onBlur',
    defaultValues: {
      productType: null,
      requiredLoanAmount: '',
      totalAmountFinanced: '',
      isGstExempt: false,
      gstFreeAmount: '',
      isCarLoan: false,
      lctApplies: false,
      isFuelEfficient: false,
      lender: '',
      otherLenderName: '',
      loanReference: '',
      balloon: {
        method: EnumsFinancialMethod.Dollar,
        amount: '',
        percentage: '',
      },
      loanRate: '',
      baseRate: '',
      brokerage: {
        method: EnablementEnumsBrokerageMethod.IncGstDollar,
        amountIncGst: '',
        amountExGst: '',
        percentageExGst: '',
      },
      itcApplies: false,
      paymentTerms: null,
      monthlyAccountFees: '',
      monthlyRepayment: '',
      lenderNotes: '',
      paymentFrequency: CalculatorsStructuredPaymentsEnumsPaymentFrequency.Monthly,
      paymentTerm: '',
      estimatedSettlement: null,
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
        totalAmountFinanced: loanDetails.lenderDetailsData.totalAmountFinanced.value,
        isGstExempt: loanDetails.isGstExempt,
        gstFreeAmount: loanDetails.gstFreeAmount.value,
        isCarLoan: loanDetails.isCarLoan,
        lctApplies: loanDetails.lctApplies,
        isFuelEfficient: loanDetails.isFuelEfficient,
        lender: loanDetails?.lenderDetailsData.lender?.id.toString() ?? '',
        otherLenderName: loanDetails?.lenderDetailsData.otherLenderName ?? '',
        loanReference: loanDetails?.lenderDetailsData.loanReference ?? '',
        balloon: {
          method: loanDetails?.lenderDetailsData.balloon?.method ?? EnumsFinancialMethod.Dollar,
          amount: loanDetails?.lenderDetailsData.balloon?.amount.value ?? '',
          percentage: loanDetails?.lenderDetailsData.balloon?.percentage.toString() ?? '',
        },
        loanRate: loanDetails?.lenderDetailsData.loanRate?.toString() ?? '',
        baseRate: loanDetails?.lenderDetailsData.baseRate?.toString() ?? '',
        brokerage: {
          method: loanDetails?.lenderDetailsData.brokerageMethod,
          amountIncGst: loanDetails?.lenderDetailsData.brokerageIncGst.amount.value ?? '',
          amountExGst: loanDetails.lenderDetailsData.brokerageExGst.amount.value ?? '',
          percentageExGst: loanDetails?.lenderDetailsData.brokerageExGst.percentage.toString() ?? '',
        },
        itcApplies: loanDetails?.itcApplies,
        paymentTerms: loanDetails?.lenderDetailsData.paymentTerms,
        monthlyAccountFees: loanDetails?.lenderDetailsData.monthlyAccountKeepingFee?.value ?? '',
        monthlyRepayment: loanDetails?.lenderDetailsData.monthlyRepayment?.value ?? '',
        lenderNotes: loanDetails?.lenderDetailsData.lenderNotes ?? '',
        paymentFrequency:
          loanDetails.lenderDetailsData.paymentFrequency ?? CalculatorsStructuredPaymentsEnumsPaymentFrequency.Monthly,
        paymentTerm: String(loanDetails.lenderDetailsData.paymentTerm ?? ''),
        settlementDate: loanDetails.settlementDate ? new Date(loanDetails.settlementDate) : null,
        estimatedSettlement: loanDetails.estimatedSettlement ? new Date(loanDetails.estimatedSettlement) : null,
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
      }

      if (productType === EnumsApplicationsProductType.ConsumerLoan) {
        setValue('gstFreeAmount', '');
        setValue('isGstExempt', false);
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('isFuelEfficient', false);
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
      }

      if (productType === EnumsApplicationsProductType.LeaseNovatedLease) {
        setValue('isGstExempt', false);
      }

      if (productType === EnumsApplicationsProductType.RentalOperatingLease) {
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('isFuelEfficient', false);
      }

      if (productType === EnumsApplicationsProductType.InsurancePremiumFunding) {
        setValue('gstFreeAmount', '');
        setValue('isGstExempt', false);
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('isFuelEfficient', false);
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
      }
    },
    [setValue, getValues]
  );

  const productType = watch('productType');

  const showBalloon = useMemo(
    () =>
      productType !== EnumsApplicationsProductType.PersonalLoan &&
      productType !== EnumsApplicationsProductType.BusinessFunding,
    [productType]
  );

  useCalculatedLoanFields(application, setValue, watch, handleSubmit);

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
                            handleProductTypeChanged(data?.value);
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

            <LoanDetailsSection title="Loan Details">
              <LenderLoanDetails control={control} lenders={lenders} register={register} watch={watch} />
            </LoanDetailsSection>

            <LoanDetailsSection title="Funding">
              <LoanFundingForm control={control} watch={watch} setValue={setValue} />
            </LoanDetailsSection>

            {showBalloon && (
              <LoanDetailsSection title="Balloon">
                <BalloonForm control={control} />
              </LoanDetailsSection>
            )}

            <LoanDetailsSection title="Term">
              <LoanTermForm
                control={control}
                isClosedWon={applicationData.status === NodifiEnumValuesApplicationStatus.ClosedWon}
              />
            </LoanDetailsSection>

            <LoanDetailsSection title="Brokerage">
              <LoanBrokerageForm control={control} />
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
