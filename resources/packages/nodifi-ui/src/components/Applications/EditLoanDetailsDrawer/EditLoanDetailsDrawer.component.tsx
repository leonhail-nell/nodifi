import { zodResolver } from '@hookform/resolvers/zod';
import { Box, CircularProgress, Divider, Stack, Typography } from '@mui/material';
import {
  CalculatorsStructuredPaymentsEnumsPaymentFrequency,
  EnablementEnumsBrokerageMethod,
  EnumsApplicationsProductType,
  EnumsFinancialMethod,
  NodifiEnumValuesApplicationStatus,
  NodifiEnumValuesFrequency,
} from '@nodifi/types';
import { ReactNode, useCallback, useMemo } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { Modal } from '../../../constants';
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
import { LoanRepaymentsSummary } from '../LoanRepaymentsSummary/LoanRepaymentsSummary.component';
import { LoanStructuredPaymentsForm } from '../LoanStructuredPaymentsForm';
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
      regularRepayment: '',
      monthlyRepayment: '',
      isRegularRepaymentAdjusted: false,
      isEffectiveRateAdjusted: false,
      lenderNotes: '',
      paymentFrequency: CalculatorsStructuredPaymentsEnumsPaymentFrequency.Monthly,
      paymentTerm: '',
      estimatedSettlement: null,
      paymentTermInMonths: '',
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
      structuredPayments: [],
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
        regularRepayment: loanDetails?.lenderDetailsData.regularRepayment?.value ?? '',
        monthlyRepayment: loanDetails?.lenderDetailsData.monthlyRepayment?.value ?? '',
        isRegularRepaymentAdjusted: loanDetails.lenderDetailsData.isRegularRepaymentAdjusted,
        isEffectiveRateAdjusted: loanDetails.lenderDetailsData.isEffectiveRateAdjusted,
        lenderNotes: loanDetails?.lenderDetailsData.lenderNotes ?? '',
        paymentFrequency:
          loanDetails.lenderDetailsData.paymentFrequency ?? CalculatorsStructuredPaymentsEnumsPaymentFrequency.Monthly,
        paymentTerm: String(loanDetails.lenderDetailsData.paymentTerm ?? ''),
        paymentTermInMonths: String(loanDetails.lenderDetailsData.paymentTermInMonths ?? ''),
        settlementDate: loanDetails.settlementDate ? new Date(loanDetails.settlementDate) : null,
        estimatedSettlement: loanDetails.estimatedSettlement ? new Date(loanDetails.estimatedSettlement) : null,
        maturityDate: loanDetails.maturityDate ? new Date(loanDetails.maturityDate) : null,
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
        structuredPayments: loanDetails.scheduledPayments.map((o) => ({
          period: o.period,
          date: new Date(o.date),
          paymentAmount: o.paymentAmount,
          plusRegularPayment: o.plusRegularPayment,
        })),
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

  const productType = watch('productType');

  const paymentFrequency = watch('paymentFrequency');

  const showBalloon = useMemo(
    () =>
      productType !== EnumsApplicationsProductType.PersonalLoan &&
      productType !== EnumsApplicationsProductType.BusinessFunding,
    [productType]
  );

  const { data: calculations } = useCalculatedLoanFields(application, setValue, watch, handleSubmit);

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
              <LenderLoanDetails
                control={control}
                lenders={lenders}
                register={register}
                watch={watch}
                getValues={getValues}
                setValue={setValue}
                application={applicationData}
              />
            </LoanDetailsSection>

            <LoanDetailsSection title="Funding">
              <LoanFundingForm control={control} watch={watch} setValue={setValue} />
            </LoanDetailsSection>

            <LoanDetailsSection title="Term">
              <LoanTermForm
                control={control}
                isClosedWon={applicationData.status === NodifiEnumValuesApplicationStatus.ClosedWon}
              />
            </LoanDetailsSection>

            {showBalloon && (
              <LoanDetailsSection title="Balloon">
                <BalloonForm control={control} />
              </LoanDetailsSection>
            )}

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

            {paymentFrequency === NodifiEnumValuesFrequency.Structured && (
              <LoanDetailsSection title="Structured Payments">
                <LoanStructuredPaymentsForm control={control} watch={watch} setValue={setValue} />
              </LoanDetailsSection>
            )}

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

            <LoanDetailsSection title="Repayment Summary">
              <LoanRepaymentsSummary control={control} watch={watch} calculations={calculations} setValue={setValue} />
            </LoanDetailsSection>
          </Stack>
        </>
      )}
    </BaseDrawer>
  );
};
