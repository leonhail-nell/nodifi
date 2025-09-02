import { Alert, List, ListItem, Stack, Typography } from '@mui/material';
import startCase from 'lodash/startCase';
import { useCallback, useMemo } from 'react';
import { HTTP_STATUS, Modal } from '../../constants';
import { useModal, useSubmitCoPilotApplication } from '../../hooks';
import { useNotifications } from '../../providers';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';

export const SubmitCoPilotDialog = ({ application }: { application?: string }) => {
  const [, close, isOpen] = useModal(Modal.SubmitCoPilotDialog);
  const { addNotification } = useNotifications();
  const {
    mutate: submitCoPilotApplication,
    isLoading: isSubmittingCoPilotApplication,
    error: validationErrors,
    reset: resetValidationErrors,
  } = useSubmitCoPilotApplication();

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
      }
    );
  }, [addNotification, application, close, submitCoPilotApplication]);

  const handleClose = useCallback(() => {
    resetValidationErrors();
    close();
  }, [close, resetValidationErrors]);

  const errors = useMemo(() => {
    return Object.entries(validationErrors?.response?.data.errors || {}).map(
      ([field, message]) => message[0] ?? startCase(field)
    );
  }, [validationErrors?.response?.data.errors]);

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
        onClick: handleClose,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      open={isOpen}
      onClose={handleClose}
      maxWidth={'md'}
    >
      <Stack spacing={2}>
        <Typography>
          After submitting the co-pilot application you will not be able to edit any of the application forms unless it
          is unlocked by the referral hub it is submitted to.
        </Typography>

        {validationErrors && (
          <Alert severity={'error'}>
            <Stack spacing={1}>
              <Typography variant={'body2'}>Failed to submit.</Typography>

              {validationErrors.status === HTTP_STATUS.UNPROCESSABLE_ENTITY && errors.length > 0 ? (
                <Typography variant={'body2'} fontWeight={400}>
                  The following data is missing, this information is required prior to submitting a co-pilot.
                </Typography>
              ) : (
                <Typography variant={'body2'} fontWeight={400}>
                  Something has gone wrong, please contact support.
                </Typography>
              )}
            </Stack>

            {validationErrors.status === HTTP_STATUS.UNPROCESSABLE_ENTITY && errors.length > 0 && (
              <List dense>
                {errors.map((field) => (
                  <ListItem key={field} sx={{ fontWeight: 400 }}>
                    {field}
                  </ListItem>
                ))}
              </List>
            )}
          </Alert>
        )}
      </Stack>
    </BaseDialog>
  );
};
