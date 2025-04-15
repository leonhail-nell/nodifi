import { Box, Stack, Typography } from '@mui/material';
import { TypeOfEnumsLenderSlug } from '@nodifi/types';
import { useCallback } from 'react';
import { useParams } from 'react-router-dom';
import { LenderLogosFromSlug, Modal } from '../../constants';
import { useModal, useSaveLoanDetails } from '../../hooks';
import { useNotifications } from '../../providers/NotificationsProvider';
import { SelectedApplicationQuote } from '../../types';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { ApplicationQuoteDetails } from './ApplicationQuoteDetails.component';

export const ApplicationQuoteUpdateLoanDetailsDrawer = ({
  lender,
  selectedQuote,
  otherLenderName,
  onSave,
}: {
  lender: TypeOfEnumsLenderSlug | null;
  selectedQuote?: SelectedApplicationQuote | null;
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
      <Stack
        justifyContent={'space-evenly'}
        spacing={3}
        sx={{
          flexDirection: {
            '@': 'column',
            '@750': 'row',
          },
        }}
      >
        <Stack spacing={3}>
          {lender && (
            <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
              <Box component={'img'} maxWidth={256} height={32} src={LenderLogosFromSlug[lender]} />
            </Stack>
          )}
          <Typography>Would you like to update the loan details based on this quote result?</Typography>
        </Stack>
        {selectedQuote && <ApplicationQuoteDetails quoteDetails={selectedQuote} />}
      </Stack>
    </BaseDrawer>
  );
};
