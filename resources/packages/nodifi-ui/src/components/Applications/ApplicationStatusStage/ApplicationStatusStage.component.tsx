import { TypeOfNodifiEnumValuesApplicationStage, TypeOfNodifiEnumValuesApplicationStatus } from '@/types/enums';
import EditOutlined from '@mui/icons-material/EditOutlined';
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
      <Typography variant="h6" fontWeight={400} sx={{ color: (theme) => theme.palette.text.secondary }}>
        {stage}
      </Typography>
      <IconButton color="primary" onClick={onClick}>
        <EditOutlined fontSize="small" color={'primary'} />
      </IconButton>
    </Stack>
  );
};
