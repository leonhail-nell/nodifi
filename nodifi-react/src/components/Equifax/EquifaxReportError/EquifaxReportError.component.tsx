import { CancelOutlined, EditOutlined } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { useNavigate } from 'react-router-dom';

// TODO: will update the types once the BE is merged to prod
export type ScoreSeekerReportResponseFailedData = {
  title: string;
  description: string;
  errorCode: string;
};

export interface EquifaxReportErrorProps {
  data: ScoreSeekerReportResponseFailedData;
}

export const EquifaxReportError = ({ data: { title, description, errorCode } }: EquifaxReportErrorProps) => {
  const navigate = useNavigate();

  return (
    <Stack spacing={3} justifyContent="center" alignItems="center" height={'100%'}>
      <CancelOutlined color="error" sx={{ fontSize: '44px' }} />
      <Stack alignItems="center">
        <Typography variant="body2">{title}</Typography>
        <Typography>{description}</Typography>
      </Stack>
      <Typography variant="small">{errorCode}</Typography>
      <Button variant="contained" sx={{ gap: 1 }} onClick={() => navigate(`/equifax/score-seeker`)}>
        <EditOutlined fontSize="small" />
        <Typography variant="button">Edit Request</Typography>
      </Button>
    </Stack>
  );
};
