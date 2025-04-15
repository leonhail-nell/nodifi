import { Stack, Typography } from '@mui/material';
import { useBlocker } from 'react-router-dom';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';

export interface UnsavedChangesDialogProps {
  onNavigate?: () => void;
  onBlocked?: () => void;
  shouldBlock: boolean | (() => boolean);
}

export const UnsavedChangesDialog = ({ onNavigate, onBlocked, shouldBlock }: UnsavedChangesDialogProps) => {
  const blocker = useBlocker(({ currentLocation, nextLocation }) => {
    const navigateBlocked =
      typeof shouldBlock === 'function'
        ? shouldBlock() && currentLocation.pathname !== nextLocation.pathname
        : shouldBlock && currentLocation.pathname !== nextLocation.pathname;

    if (navigateBlocked) {
      onBlocked?.();
    }

    if (!navigateBlocked) {
      onNavigate?.();
    }

    return navigateBlocked;
  });

  return (
    <BaseDialog
      title={'Unsaved Changes'}
      open={blocker.state === 'blocked'}
      primaryAction={{
        text: 'Discard & Continue',
        onClick: () => blocker.proceed?.(),
        buttonProps: {
          variant: 'text',
          color: 'error',
        },
      }}
      secondaryAction={{
        text: 'Stay On Page',
        onClick: () => blocker.reset?.(),
        buttonProps: {
          variant: 'text',
          color: 'primary',
        },
      }}
      onClose={() => blocker.reset?.()}
    >
      <Stack spacing={2}>
        <Typography>There are validation errors.</Typography>

        <Typography>If you leave this page your changes will not be saved.</Typography>
      </Stack>
    </BaseDialog>
  );
};
