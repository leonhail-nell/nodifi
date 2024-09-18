import {
  BaseDrawer,
  CurrencyField,
  FeesRequirements,
  FieldWrapper,
  KeyValue,
  LayoutGrid,
  LenderLoanDetails,
} from '@/components';
import { Modal } from '@/constants';
import { useLenders, useModal, useUpdateLoanSpecificDetails } from '@/hooks';
import { useNotifications } from '@/providers';
import { EditLoanSpecificDetailsSchemaType, editLoanSpecificDetailsSchema } from '@/schemas';
import { EnumsReferralHubsReferralHubLoanType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Divider, Stack } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { PayoutDetails } from './PayoutDetails';

type EditLoanDetailsDrawerProps = {
  loan: App.Enablement.Data.Responses.LoanDetailsData;
};

export const EditLoanDetailsDrawer = ({ loan }: EditLoanDetailsDrawerProps) => {
  const { application } = useParams();
  const { data: lenders } = useLenders({ includeOther: true });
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
      requiredLoanAmount: loan.lenderDetailsData.requiredAmount?.value,
      lender: loan.lenderDetailsData.lender?.id.toString() ?? '',
      otherLenderName: loan.lenderDetailsData.otherLenderName ?? '',
      loanReference: loan.lenderDetailsData.loanReference ?? '',
      loanTerm: loan.lenderDetailsData?.loanTerm
        ? String(loan.lenderDetailsData.loanTerm)
        : loan.lenderDetailsData.loanTerm,
      balloon: loan.lenderDetailsData.balloon?.value ?? '',
      loanRate: loan.lenderDetailsData.loanRate?.toString() ?? '',
      baseRate: loan.lenderDetailsData.baseRate?.toString() ?? '',
      brokerage: loan.lenderDetailsData.brokerageIncGst?.value ?? '',
      paymentFrequency: loan.lenderDetailsData.paymentFrequency,
      paymentTerms: loan.lenderDetailsData.paymentTerms,
      monthlyAccountFees: loan.lenderDetailsData.monthlyAccountKeepingFee?.value ?? '',
      monthlyRepayment: loan.lenderDetailsData.monthlyRepayment?.value ?? '',
      lenderNotes: loan.lenderDetailsData.lenderNotes ?? '',
      feeRequirements: {
        saleType: loan.fundingRequirementsData?.saleType ?? null,
        personalLoanReason: loan.lenderDetailsData.personalLoanReason ?? null,
        originationFee: loan.fundingInsuranceData.originationFee?.value ?? '',
        originationFeeFinanced: loan.fundingInsuranceData.originationFeeFinanced,
        lenderRebate: loan.fundingInsuranceData.lenderRebate?.value ?? '',
        establishmentFee: loan.fundingInsuranceData.establishmentFee?.value ?? '',
        establishmentFeeFinanced: loan.fundingInsuranceData.establishmentFeeFinanced,
        riskFee: loan.fundingInsuranceData.riskFee?.value ?? '',
        riskFeeFinanced: loan.fundingInsuranceData.riskFeeFinanced,
        ppsrFee: loan.fundingInsuranceData.ppsrFee?.value ?? '',
        ppsrFeeFinanced: loan.fundingInsuranceData.ppsrFeeFinanced,
        otherBankFees: loan.fundingInsuranceData.otherBankFees?.value ?? '',
        otherBankFeesFinanced: loan.fundingInsuranceData.otherBankFeesFinanced,
      },
      payout: {
        payoutQuote: loan.payoutData.payoutQuote?.value ?? '',
        payoutQuoteExpiry: loan.payoutData.payoutExpiry ? new Date(loan.payoutData.payoutExpiry) : null,
        actualPayoutAmount: loan.payoutData.actualPayoutAmount?.value ?? '',
      },
    },
  });
  const [, close, isOpen] = useModal(Modal.EditLoanDetailsDrawer);

  const handleClose = useCallback(() => {
    reset();
    close();
  }, [close, reset]);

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
  }, [handleSubmit, handleClose, updateLoanDetails, application, addNotification]);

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
      <Stack spacing={2}>
        <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6, xl: 4 }} alignItems={'center'}>
          {loan.isUnsecured ? (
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
            <KeyValue keyText={'Required Amount'} valueText={loan.lenderDetailsData.requiredAmount?.currency} />
          )}
          <KeyValue
            keyText={'Total Amount Financed'}
            valueText={loan.lenderDetailsData.totalAmountFinanced?.currency}
          />
        </LayoutGrid>

        <Divider />

        <LenderLoanDetails
          control={control}
          lenders={lenders}
          register={register}
          isSecured={!loan.isUnsecured}
          watch={watch}
        />

        <FeesRequirements
          control={control}
          watch={watch}
          initialTotalUpfrontFees={Number(loan.fundingInsuranceData.totalUpfrontFees?.value)}
          initialTotalFinancedFees={Number(loan.fundingInsuranceData.totalFinancedFees?.value)}
          isSecured={!loan.isUnsecured}
          isPersonalLoan={loan.lenderDetailsData.loanType === EnumsReferralHubsReferralHubLoanType.PersonalLoan}
        />

        <PayoutDetails control={control} />
      </Stack>
    </BaseDrawer>
  );
};
