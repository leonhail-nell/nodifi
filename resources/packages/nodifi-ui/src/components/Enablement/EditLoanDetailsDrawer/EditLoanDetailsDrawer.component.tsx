import { BaseDrawer, FeesRequirements, KeyValue, LayoutGrid, LenderLoanDetails } from '@/components';
import { Modal } from '@/constants';
import { useLenders, useModal, useUpdateLoanSpecificDetails } from '@/hooks';
import { useNotifications } from '@/providers';
import { EditLoanSpecificDetailsSchemaType, editLoanSpecificDetailsSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Divider, Stack } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { PayoutDetails } from './PayoutDetails';

type EditLoanDetailsDrawerProps = {
  loan: App.Data.Applications.LoanData;
};

export const EditLoanDetailsDrawer = ({ loan }: EditLoanDetailsDrawerProps) => {
  const { application } = useParams();
  const { data: lenders } = useLenders();
  const { mutate: updateLoanDetails, isLoading: updatingLoanDetails } = useUpdateLoanSpecificDetails();
  const { addNotification } = useNotifications();

  const { control, handleSubmit, register, reset, watch } = useForm<EditLoanSpecificDetailsSchemaType>({
    resolver: zodResolver(editLoanSpecificDetailsSchema),
    mode: 'onBlur',
    defaultValues: {
      lender: '',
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
      },
    },
  });
  const [, close, isOpen] = useModal(Modal.EditLoanDetailsDrawer);

  const handleClose = useCallback(() => {
    reset();
    close();
  }, [close, reset]);

  const handleSave = useCallback(() => {
    handleSubmit((data) => {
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
    });
    handleClose();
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
        <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6, xl: 4 }}>
          <KeyValue keyText={'Required Amount'} valueText={loan.requiredLoanAmount.currency} />
          <KeyValue keyText={'Total Amount Financed'} valueText={loan.actualTotalAmountFinanced.currency} />
        </LayoutGrid>

        <Divider />

        <LenderLoanDetails control={control} lenders={lenders} register={register} />

        <FeesRequirements control={control} watch={watch} />

        <PayoutDetails control={control} />
      </Stack>
    </BaseDrawer>
  );
};
