import { BaseDrawer } from '@/components';
import { Modal } from '@/constants';
import { useModal, useSaveLoanDetails } from '@/hooks';
import { useNotifications } from '@/providers';
import { TypeOfEnumsLenderSlug } from '@/types/enums';
import { Typography } from '@mui/material';
import { useCallback } from 'react';
import { useParams } from 'react-router-dom';

export const ApplicationQuoteUpdateLoanDetailsDrawer = ({
  lender,
  otherLenderName,
  onSave,
}: {
  lender: TypeOfEnumsLenderSlug | null;
  otherLenderName?: string;
  onSave?: (onSuccess: () => void) => void;
}) => {
  const { application, quote } = useParams();
  const { mutate: saveLoanDetails, isLoading } = useSaveLoanDetails();
  const [, close, isOpen] = useModal(Modal.QuoteUpdateLoanDetailsDrawer);
  const { addNotification } = useNotifications();

  const handleSave = useCallback(() => {
    if (!application) {
      addNotification({
        title: 'Application ID is required',
        severity: 'error',
      });
      return;
    }

    if (!quote) {
      addNotification({
        title: 'Quote ID is required',
        severity: 'error',
      });
      return;
    }

    onSave?.(() =>
      saveLoanDetails(
        { application, applicationQuote: quote, lender, otherLenderName },
        {
          onSuccess: () => {
            addNotification({
              title: 'Loan details updated',
              severity: 'success',
            });

            close();
          },
          onError: () => {
            addNotification({
              title: 'Failed to update loan details',
              severity: 'error',
            });
          },
        }
      )
    );
  }, [addNotification, application, close, lender, onSave, otherLenderName, quote, saveLoanDetails]);

  return (
    <BaseDrawer
      open={isOpen}
      title={'Update Loan Details'}
      onClose={close}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          loading: isLoading,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
      }}
    >
      <Typography>Would you like to update the loan details based on this quote result?</Typography>
    </BaseDrawer>
  );
};
