import { BaseDialog } from '@/index';
import { Typography } from '@mui/material';
import { useCallback, useState } from 'react';
import { useBlocker } from 'react-router-dom';

export interface UnsavedChangesDialogProps {
  isDirty: boolean;
}

export const UnsavedChangesDialog = ({ isDirty }: UnsavedChangesDialogProps) => {
  const [navigateDialogOpen, setNavigateDialogOpen] = useState(false);

  const handleNavigation = useCallback(() => {
    setNavigateDialogOpen(isDirty);
    return isDirty;
  }, [isDirty]);

  const blockNavigation = useBlocker(handleNavigation);

  return (
    <BaseDialog
      title={'Unsaved Changes'}
      primaryAction={{
        text: 'Leave Page',
        onClick: () => blockNavigation?.proceed?.(),
        buttonProps: {
          variant: 'text',
          color: 'error',
        },
      }}
      secondaryAction={{
        text: 'Stay On Page',
        onClick: () => setNavigateDialogOpen(false),
        buttonProps: {
          variant: 'text',
          color: 'primary',
        },
      }}
      open={navigateDialogOpen}
      onClose={() => setNavigateDialogOpen(false)}
    >
      <Typography>
        There are changes which have not been saved. If you leave this page these changes will be lost.
      </Typography>
    </BaseDialog>
  );
};
