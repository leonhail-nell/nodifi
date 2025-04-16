import { Stack, Typography } from '@mui/material';
import { useBlocker } from 'react-router-dom';
import { UnsavedChangesDialogContent } from '../../constants';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';

export interface UnsavedChangesDialogProps {
  title?: string;
  subTitle?: string;
  description?: string;
  onNavigate?: () => void;
  onBlocked?: () => void;
  shouldBlock: boolean | (() => boolean);
  onNextLocation?: (location: string) => void;
}

export const UnsavedChangesDialog = ({
  title,
  subTitle,
  description,
  onNavigate,
  onBlocked,
  shouldBlock,
  onNextLocation,
}: UnsavedChangesDialogProps) => {
  const blocker = useBlocker(({ currentLocation, nextLocation }) => {
    const navigateBlocked =
      typeof shouldBlock === 'function'
        ? shouldBlock() && currentLocation.pathname !== nextLocation.pathname
        : shouldBlock && currentLocation.pathname !== nextLocation.pathname;

    if (navigateBlocked) {
      onBlocked?.();
      onNextLocation?.(nextLocation.pathname);
    }

    if (!navigateBlocked) {
      onNavigate?.();
    }

    return navigateBlocked;
  });

  return (
    <BaseDialog
      title={title ?? UnsavedChangesDialogContent.title}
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
        <Typography>{subTitle ?? UnsavedChangesDialogContent.subTitle}</Typography>

        <Typography>{description ?? UnsavedChangesDialogContent.description}</Typography>
      </Stack>
    </BaseDialog>
  );
};
