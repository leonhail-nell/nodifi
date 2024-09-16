import { Stack, Typography } from '@mui/material';

export const WestpacSettingsDescription = () => {
  return (
    <Stack spacing={0}>
      <Typography fontWeight="fontWeightBold">DriveOnline Credentials</Typography>
      <Typography>
        Add your Westpac DriveOnline email address and password to activate your Westpac integrated submission.
      </Typography>
    </Stack>
  );
};
