import EditOutlined from '@mui/icons-material/EditOutlined';
import LockOpenIcon from '@mui/icons-material/LockOpen';
import LockOutlinedIcon from '@mui/icons-material/LockOutlined';
import Shuffle from '@mui/icons-material/Shuffle';
import { Button, IconButton, Stack, Tooltip, Typography } from '@mui/material';
import { TypeOfNodifiEnumValuesAppLoanType } from '@nodifi/types';
import { MouseEvent, useCallback, useMemo } from 'react';
import { useToggleApplicationLocked } from '../../hooks';

export interface ApplicationStatusStageProps {
  application: App.Data.Applications.ApplicationData & {
    loan: App.Data.Applications.LoanData | null;
    type: TypeOfNodifiEnumValuesAppLoanType;
  };
  onClick: (e: MouseEvent<HTMLElement>) => void;
  onClickOwner: (e: MouseEvent<HTMLElement>) => void;
}

export const ApplicationStatusStage = ({ application, onClick, onClickOwner }: ApplicationStatusStageProps) => {
  const { guid, status, stage, applicationUserContext, isCoPilot, locked, coPilotStatus, ownerName } = application;
  const { mutate: toggleApplicationLocked, isLoading } = useToggleApplicationLocked();

  const handleToggleLocked = useCallback(() => {
    toggleApplicationLocked({ application: guid });
  }, [guid, toggleApplicationLocked]);

  const isLockedText = useMemo(() => (locked ? 'Locked' : 'Unlocked'), [locked]);

  if (!!applicationUserContext?.isEditApplicationDisabled) {
    return (
      <Stack spacing={1} direction={'row'} alignItems={'center'} mt={1}>
        <Typography variant="h6">{coPilotStatus}</Typography>
      </Stack>
    );
  }

  return (
    <Stack spacing={2} direction={'row'} alignItems={'center'} mt={1}>
      {isCoPilot && !applicationUserContext?.isCoPilotReferredBy && (
        <>
          <Tooltip title={`Referrer Application Access ${isLockedText}`}>
            <Button
              disabled={isLoading}
              onClick={handleToggleLocked}
              variant={'text'}
              startIcon={locked ? <LockOutlinedIcon /> : <LockOpenIcon />}
            >
              {isLockedText}
            </Button>
          </Tooltip>

          <Typography variant={'h3'}>·</Typography>
        </>
      )}
      <Stack direction={'row'} alignItems={'center'} spacing={1}>
        <Typography variant={'h6'}>Assigned To:</Typography>
        <Typography variant={'h6'} fontWeight={400} sx={{ color: (theme) => theme.palette.text.secondary }}>
          {ownerName}
        </Typography>
        {!!applicationUserContext?.canUpdateApplicationOwner && (
          <IconButton color={'primary'} onClick={onClickOwner}>
            <Shuffle fontSize={'small'} color={'primary'} />
          </IconButton>
        )}
      </Stack>
      <Stack direction={'row'} alignItems={'center'} spacing={1}>
        <Typography variant="h6">{status}</Typography>
        <Typography variant="h3">·</Typography>
        <Typography variant="h6" fontWeight={400} sx={{ color: (theme) => theme.palette.text.secondary }}>
          {stage}
        </Typography>
        <IconButton color="primary" onClick={onClick}>
          <EditOutlined fontSize="small" color={'primary'} />
        </IconButton>
      </Stack>
    </Stack>
  );
};
