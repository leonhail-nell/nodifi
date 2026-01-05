import { Stack, Typography } from '@mui/material';
import { ReactElement, useCallback } from 'react';
import { useParams } from 'react-router-dom';
import { Modal } from '../../../constants';
import { useApplication, useModal } from '../../../hooks';
import { ChangeApplicationStatusDialog } from '../../Applications/ChangeApplicationStatusDialog.component';

export const ApplicationStageAndStatus = (): ReactElement => {
  const { application } = useParams();
  const { data: applicationData } = useApplication(application);
  const [openChangeApplicationStatus] = useModal(Modal.ChangeApplicationStatusDialog);

  const handleOpenStatusAndStageModal = useCallback(() => {
    if (applicationData?.applicationUserContext?.isEditApplicationDisabled) {
      return;
    }

    openChangeApplicationStatus();
  }, [applicationData, openChangeApplicationStatus]);

  return (
    <>
      <Stack
        direction="row"
        spacing={1}
        alignItems="center"
        justifyContent="center"
        sx={{
          p: 1,
          bgcolor: 'grey.50',
          width: '100%',
          '&:hover': {
            cursor: applicationData?.applicationUserContext?.isEditApplicationDisabled ? 'default' : 'pointer',
            bgcolor: applicationData?.applicationUserContext?.isEditApplicationDisabled ? 'grey.50' : 'grey.100',
          },
        }}
        onClick={handleOpenStatusAndStageModal}
      >
        <Typography variant="body2">{applicationData?.status}</Typography>
        <Typography variant="small">•</Typography>
        <Typography variant="body1" sx={{ color: 'text.secondary' }}>
          {applicationData?.stage}
        </Typography>
      </Stack>

      <ChangeApplicationStatusDialog />
    </>
  );
};
