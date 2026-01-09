import { Stack, Typography } from '@mui/material';
import { ReactElement, useCallback, useMemo } from 'react';
import { useParams } from 'react-router-dom';
import { Modal } from '../../../constants';
import { useApplication, useModal } from '../../../hooks';
import { usePlatformContext } from '../../../providers';
import { ChangeApplicationStatusDialog } from '../../Applications/ChangeApplicationStatusDialog.component';

export const ApplicationStageAndStatus = (): ReactElement => {
  const { application } = useParams();
  const { isAfx } = usePlatformContext();
  const { data: applicationData } = useApplication(application);
  const [openChangeApplicationStatus] = useModal(Modal.ChangeApplicationStatusDialog);

  const disableStageAndStatus = useMemo(
    () => isAfx || applicationData?.applicationUserContext?.isEditApplicationDisabled,
    [isAfx, applicationData?.applicationUserContext?.isEditApplicationDisabled]
  );

  const handleOpenStatusAndStageModal = useCallback(() => {
    if (disableStageAndStatus) {
      return;
    }

    openChangeApplicationStatus();
  }, [openChangeApplicationStatus, disableStageAndStatus]);

  const stageAndStatus = useMemo(() => {
    if (isAfx) {
      return <Typography variant="body2">{applicationData?.coPilotStatus}</Typography>;
    }

    return (
      <>
        <Typography variant="body2">{applicationData?.status}</Typography>
        <Typography variant="small">•</Typography>
        <Typography variant="body1" sx={{ color: 'text.secondary' }}>
          {applicationData?.stage}
        </Typography>
      </>
    );
  }, [isAfx, applicationData]);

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
            cursor: disableStageAndStatus ? 'default' : 'pointer',
            bgcolor: disableStageAndStatus ? 'grey.50' : 'grey.100',
          },
        }}
        onClick={handleOpenStatusAndStageModal}
      >
        {stageAndStatus}
      </Stack>

      <ChangeApplicationStatusDialog />
    </>
  );
};
