import { CircularProgress, Stack, Typography } from '@mui/material';
export const EquifaxReportRunning = ({ title = '' }: { title?: string }) => {
  return (
    <Stack spacing={2} justifyContent="center" alignItems="center" flexGrow={1} alignSelf="center">
      <CircularProgress sx={{ mb: 3 }} />
      <Typography variant="body2">{title}</Typography>
      <Typography variant="small">
        This can take up to 1 minute. You can leave this screen and come back once the report has finished running.
      </Typography>
    </Stack>
  );
};
