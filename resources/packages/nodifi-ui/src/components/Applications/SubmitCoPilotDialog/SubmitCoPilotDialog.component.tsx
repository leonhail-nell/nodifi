import { BaseDialog } from '@/components';
import { Modal } from '@/constants';
import { useModal, useSubmitCoPilotApplication } from '@/hooks';
import { useNotifications } from '@/providers';
import {
  Stack,
  Typography,
} from '@mui/material';
import { useCallback } from 'react';

export const SubmitCoPilotDialog = ({ application }: { application?: string }) => {
  const [, close, isOpen] = useModal(Modal.SubmitCoPilotDialog);
  const { addNotification } = useNotifications();
  const { mutate: submitCoPilotApplication, isLoading: isSubmittingCoPilotApplication } = useSubmitCoPilotApplication();

  const handleSubmitCoPilot = useCallback(async () => {
    submitCoPilotApplication(
        { application }, 
        { 
            onSuccess: () => {
                addNotification({
                  title: 'Submitted Co-Pilot successfully!',
                  severity: 'success',
                });
                close();
            },
            onError: () => {
                addNotification({
                    title: 'Failed to Submit Co-Pilot',
                    severity: 'error',
                });
                close();
            }
        }
    );
  }, [addNotification, application, close, submitCoPilotApplication]);

  return (
    <BaseDialog
      title={'Submit Co-Pilot'}
      titleProps={{
        variant: 'h6',
      }}
      primaryAction={{
        text: 'Submit Co-Pilot',
        onClick: handleSubmitCoPilot,
        buttonProps: {
          variant: 'text',
          color: 'primary',
          disabled: isSubmittingCoPilotApplication,
          loading: isSubmittingCoPilotApplication,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      open={isOpen}
      onClose={close}
      maxWidth={'md'}
    >
      <Stack spacing={2}>
        <Typography>
            After submitting the co-pilot application you will not be able to edit any of the application forms unless it is unlocked by the referral hub it is submitted to.
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
