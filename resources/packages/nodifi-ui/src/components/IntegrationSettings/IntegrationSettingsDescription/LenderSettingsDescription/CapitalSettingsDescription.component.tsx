import { Stack, Typography } from '@mui/material';

export const CapitalSettingsDescription = () => {
  return (
    <Stack spacing={1}>
      <Typography>DriveOnline Credentials</Typography>
      <Typography variant={'caption'} color={'text.secondary'}>
        Add your Capital DriveOnline email address and password to activate your Capital integrated submission.
      </Typography>
    </Stack>
  );
};
