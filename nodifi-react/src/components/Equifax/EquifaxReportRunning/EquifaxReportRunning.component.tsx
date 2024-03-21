import { CircularProgress, Stack, Typography } from '@mui/material';
export const EquifaxReportRunning = ({ name = '' }: { name?: string }) => {
  return (
    <Stack spacing={2} justifyContent="center" alignItems="center" height={'100%'}>
      <CircularProgress sx={{ mb: 3 }} />
      <Typography variant="body2">Retrieving Equifax Score Seeker Report for {name}.</Typography>
      <Typography variant="small">
        This can take up to 1 minute. You can leave this screen and come back once the report has finished running.
      </Typography>
    </Stack>
  );
};
