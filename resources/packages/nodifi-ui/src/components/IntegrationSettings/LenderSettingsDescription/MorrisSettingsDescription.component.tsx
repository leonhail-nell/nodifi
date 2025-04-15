import { Box, Stack, Typography } from '@mui/material';

export const MorrisSettingsDescription = () => {
  return (
    <Stack spacing={2}>
      <Box>
        <Typography fontWeight="fontWeightBold">Accredited with Morris Finance:</Typography>
        <Typography>Enter your full name, email address, and mobile number into the fields.</Typography>
      </Box>
      <Box>
        <Typography fontWeight="fontWeightBold">If you are not accredited with Morris:</Typography>
        <Typography>
          Please reach out to the Loan Market Accreditations Team for more information on how you can become accredited.
        </Typography>
      </Box>
    </Stack>
  );
};
