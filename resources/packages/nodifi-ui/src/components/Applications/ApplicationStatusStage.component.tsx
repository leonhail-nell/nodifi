import EditOutlined from '@mui/icons-material/EditOutlined';
import LockOpenIcon from '@mui/icons-material/LockOpen';
import LockOutlinedIcon from '@mui/icons-material/LockOutlined';
import Shuffle from '@mui/icons-material/Shuffle';
import { Button, IconButton, Stack, Tooltip, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { TypeOfNodifiEnumValuesAppLoanType } from '@nodifi/types';
import { MouseEvent, useCallback } from 'react';
import { useToggleApplicationLocked, useToggleFactFindAccess } from '../../hooks';
import { CoPilotIcon } from '../common/Icons/CoPilotIcon.component';

export interface ApplicationStatusStageProps {
  application: App.Data.Applications.ApplicationData & {
    loan: App.Data.Applications.LoanData | null;
    type: TypeOfNodifiEnumValuesAppLoanType;
  };
  showFactFindToggle: boolean;
  onClick: (e: MouseEvent<HTMLElement>) => void;
  onClickOwner: (e: MouseEvent<HTMLElement>) => void;
}

export const ApplicationStatusStage = ({
  application,
  onClick,
  onClickOwner,
  showFactFindToggle,
}: ApplicationStatusStageProps) => {
  const { guid, status, stage, applicationUserContext, isCoPilot, locked, factFindLocked, coPilotStatus, ownerName } =
    application;
  const { mutate: toggleFactFindAccess, isPending: isFactAccessPending } = useToggleFactFindAccess();
  const { mutate: toggleCoPilotAccess, isPending: isCoPilotAccessPending } = useToggleApplicationLocked();

  const handleCoPilotToggleLocked = useCallback(() => {
    toggleCoPilotAccess({ application: guid });
  }, [guid, toggleCoPilotAccess]);

  const handleFactFindToggleLocked = useCallback(() => {
    toggleFactFindAccess({ application: guid });
  }, [guid, toggleFactFindAccess]);

  if (!!applicationUserContext?.isEditApplicationDisabled) {
    return (
      <Stack spacing={1} direction={'row'} alignItems={'center'} mt={1}>
        <Typography variant="h6">{coPilotStatus}</Typography>
      </Stack>
    );
  }

  return (
    <Stack spacing={1} direction={'row'} alignItems={'center'} mt={1}>
      {isCoPilot && !applicationUserContext?.isCoPilotReferredBy && (
        <>
          <Tooltip
            title={`Co-Pilot Referrer Application Access ${t('toggleButton', { ns: 'enablementCoPilot', context: String(locked) })}`}
          >
            <Button
              disabled={isCoPilotAccessPending}
              onClick={handleCoPilotToggleLocked}
              variant={'text'}
              startIcon={
                <Stack direction={'row'} alignItems={'center'} spacing={1}>
                  <CoPilotIcon />
                  {locked ? <LockOutlinedIcon fontSize={'small'} /> : <LockOpenIcon fontSize={'small'} />}
                </Stack>
              }
              sx={{
                backgroundColor: (theme) => theme.palette.grey[50],
                paddingX: 1.5,
                '&:hover': {
                  backgroundColor: (theme) => theme.palette.grey[100],
                },
              }}
            >
              {t('toggleButton', { ns: 'enablementCoPilot', context: String(locked) })}
            </Button>
          </Tooltip>

          <Typography variant={'h3'}>·</Typography>
        </>
      )}

      {showFactFindToggle && (
        <>
          <Tooltip
            title={`Fact Find Application Access ${t('toggleButton', { ns: 'clientPortal', context: String(factFindLocked) })}`}
          >
            <Button
              disabled={isFactAccessPending}
              onClick={handleFactFindToggleLocked}
              variant={'text'}
              startIcon={factFindLocked ? <LockOutlinedIcon fontSize={'small'} /> : <LockOpenIcon fontSize={'small'} />}
              sx={{
                paddingX: 1.5,
              }}
            >
              {t('toggleButton', { ns: 'clientPortal', context: String(factFindLocked) })}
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
