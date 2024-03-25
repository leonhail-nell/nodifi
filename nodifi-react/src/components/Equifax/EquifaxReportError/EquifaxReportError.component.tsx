import { CancelOutlined, EditOutlined } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { useNavigate } from 'react-router-dom';

export const EquifaxReportError = ({
  title,
  message,
  code,
}: App.Equifax.Data.ScoreSeeker.Responses.FailedScoreData) => {
  const navigate = useNavigate();

  return (
    <Stack spacing={3} justifyContent="center" alignItems="center" height={'100%'}>
      <CancelOutlined color="error" sx={{ fontSize: '44px' }} />
      <Stack alignItems="center">
        <Typography variant="body2">{title}</Typography>
        <Typography maxWidth={800} textAlign={'center'}>
          {message}
        </Typography>
      </Stack>
      <Typography variant="small">{code}</Typography>
      <Button variant="contained" sx={{ gap: 1 }} onClick={() => navigate(`/equifax/score-seeker`)}>
        <EditOutlined fontSize="small" />
        <Typography variant="button">Edit Request</Typography>
      </Button>
    </Stack>
  );
};
