import { Stack, Typography } from '@mui/material';

export const BankStatementsComplete = ({
  completeDescription = 'Your statements have been retrieved successfully. You may close this window.',
}: {
  completeDescription?: string;
}) => {
  return (
    <Stack height="100%" spacing={2} justifyContent={'flex-start'}>
      <Typography variant="h3">Thank You!</Typography>
      <Typography>{completeDescription}</Typography>
    </Stack>
  );
};
