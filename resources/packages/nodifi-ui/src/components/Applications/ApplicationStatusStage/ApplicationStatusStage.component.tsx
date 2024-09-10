import {
  NodifiEnumValuesApplicationStatus,
  TypeOfNodifiEnumValuesApplicationStage,
  TypeOfNodifiEnumValuesApplicationStatus,
} from '@/types/enums';
import { EditOutlined } from '@mui/icons-material';
import { IconButton, Stack, Typography } from '@mui/material';
import { MouseEvent } from 'react';

export interface ApplicationStatusStageProps {
  status?: TypeOfNodifiEnumValuesApplicationStatus;
  stage?: TypeOfNodifiEnumValuesApplicationStage;
  onClick: (e: MouseEvent<HTMLElement>) => void;
}

export const ApplicationStatusStage = ({ status, stage, onClick }: ApplicationStatusStageProps) => {
  return (
    <Stack spacing={1} direction={'row'} alignItems={'center'} mt={1}>
      <Typography variant="h6">{status}</Typography>
      <Typography variant="h3">·</Typography>
      <Typography variant="h6" fontWeight={400} color={(theme) => theme.palette.text.secondary}>
        {stage}
      </Typography>
      <IconButton
        color="primary"
        onClick={onClick}
        disabled={
          status === NodifiEnumValuesApplicationStatus.ClosedLost ||
          status === NodifiEnumValuesApplicationStatus.ClosedWon
        }
      >
        <EditOutlined
          fontSize="small"
          color={
            status === NodifiEnumValuesApplicationStatus.ClosedLost ||
            status === NodifiEnumValuesApplicationStatus.ClosedWon
              ? 'disabled'
              : 'primary'
          }
        />
      </IconButton>
    </Stack>
  );
};
