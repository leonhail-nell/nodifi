import { Stack, Typography } from '@mui/material';

export const BankStatementsComplete = () => {
  return (
    <Stack height="100%" spacing={2} justifyContent={'flex-start'}>
      <Typography variant="h3">Thank You!</Typography>
      <Typography>Your statements have been retrieved successfully. You may close this window.</Typography>
    </Stack>
  );
};
