import { Stack, Typography } from '@mui/material';

export const SimpleKycSettingsDescription = () => {
  return (
    <Stack spacing={1}>
      <Typography>Email your LMG Asset Finance state manager to obtain your SimpleKYC credentials.</Typography>
      <Typography>
        Once you have your personal API Credentials, please input them to the Nodifi credential system. You will then be
        able to use their tool.
      </Typography>
    </Stack>
  );
};
