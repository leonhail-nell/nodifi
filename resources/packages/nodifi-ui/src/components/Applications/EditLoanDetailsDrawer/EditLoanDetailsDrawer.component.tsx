import {
  BaseDrawer,
  CurrencyField,
  FeesRequirements,
  FieldWrapper,
  KeyValue,
  LayoutGrid,
  LenderLoanDetails,
  PayoutDetails,
} from '@/components';
import { Modal } from '@/constants';
import { useGetLoanSpecificDetails, useLenders, useModal, useUpdateLoanSpecificDetails } from '@/hooks';
import { useNotifications } from '@/providers';
import { EditLoanSpecificDetailsSchemaType, editLoanSpecificDetailsSchema } from '@/schemas';
import { EnumsReferralHubsReferralHubLoanType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { CircularProgress, Divider, Stack } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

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
  } = useForm<EditLoanSpecificDetailsSchemaType>({
    resolver: zodResolver(editLoanSpecificDetailsSchema),
    mode: 'onBlur',
    defaultValues: {
      requiredLoanAmount: '',
      lender: '',
      otherLenderName: '',
      loanReference: '',
      loanTerm: null,
      balloon: '',
      loanRate: '',
      baseRate: '',
      brokerage: '',
      paymentFrequency: null,
      paymentTerms: null,
      monthlyAccountFees: '',
      monthlyRepayment: '',
      lenderNotes: '',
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
      },
      payout: {
        payoutQuote: '',
        payoutQuoteExpiry: null,
        actualPayoutAmount: '',
        actualPayoutDate: null,
      },
    },
    ...(isSuccess && {
      values: {
        requiredLoanAmount: loanDetails?.lenderDetailsData.requiredAmount?.value,
        lender: loanDetails?.lenderDetailsData.lender?.id.toString() ?? '',
        otherLenderName: loanDetails?.lenderDetailsData.otherLenderName ?? '',
        loanReference: loanDetails?.lenderDetailsData.loanReference ?? '',
        loanTerm: loanDetails?.lenderDetailsData?.loanTerm
          ? String(loanDetails?.lenderDetailsData.loanTerm)
          : loanDetails?.lenderDetailsData.loanTerm,
        balloon: loanDetails?.lenderDetailsData.balloon?.value ?? '',
        loanRate: loanDetails?.lenderDetailsData.loanRate?.toString() ?? '',
        baseRate: loanDetails?.lenderDetailsData.baseRate?.toString() ?? '',
        brokerage: loanDetails?.lenderDetailsData.brokerageIncGst?.value ?? '',
        paymentFrequency: loanDetails?.lenderDetailsData.paymentFrequency,
        paymentTerms: loanDetails?.lenderDetailsData.paymentTerms,
        monthlyAccountFees: loanDetails?.lenderDetailsData.monthlyAccountKeepingFee?.value ?? '',
        monthlyRepayment: loanDetails?.lenderDetailsData.monthlyRepayment?.value ?? '',
        lenderNotes: loanDetails?.lenderDetailsData.lenderNotes ?? '',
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
        },
        payout: {
          payoutQuote: loanDetails?.payoutData.payoutQuote?.value ?? '',
          payoutQuoteExpiry: loanDetails?.payoutData.payoutExpiry
            ? new Date(loanDetails?.payoutData.payoutExpiry)
            : null,
          actualPayoutAmount: loanDetails?.payoutData.actualPayoutAmount?.value ?? '',
          actualPayoutDate: loanDetails?.payoutData.actualPayoutDate
            ? new Date(loanDetails?.payoutData.actualPayoutDate)
            : null,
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
      (error) => console.log(error)
    )();
  }, [handleSubmit, handleClose, updateLoanDetails, application, addNotification, onSave]);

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
    >
      {isLoading && <CircularProgress size={32} sx={{ position: 'sticky', top: '50%', left: '50%' }} />}
      {isSuccess && (
        <>
          <Stack spacing={2}>
            <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6, xl: 4 }} alignItems={'center'}>
              {loanDetails?.isUnsecured ? (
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

            <LenderLoanDetails
              control={control}
              lenders={lenders}
              register={register}
              isSecured={!loanDetails?.isUnsecured}
              watch={watch}
            />

            <FeesRequirements
              control={control}
              watch={watch}
              initialTotalUpfrontFees={Number(loanDetails?.fundingInsuranceData.totalUpfrontFees?.value)}
              initialTotalFinancedFees={Number(loanDetails?.fundingInsuranceData.totalFinancedFees?.value)}
              isSecured={!loanDetails?.isUnsecured}
              isPersonalLoan={
                loanDetails?.lenderDetailsData.loanType === EnumsReferralHubsReferralHubLoanType.PersonalLoan
              }
            />

            <PayoutDetails control={control} />
          </Stack>
        </>
      )}
    </BaseDrawer>
  );
};
