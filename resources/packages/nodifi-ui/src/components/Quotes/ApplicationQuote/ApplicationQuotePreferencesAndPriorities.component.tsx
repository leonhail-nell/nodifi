import { Box, Stack, Typography } from '@mui/material';

export const ApplicationQuotePreferencesAndPriorities = () => {
  return (
    <Stack spacing={2}>
      <Typography variant="h4">Preferences and Priorities</Typography>

      <Stack spacing={3} direction="row">
        <Box width={200}>
          <Typography color="text.secondary" variant="small">
            Loan Amount
          </Typography>
          <Typography>$100,000</Typography>
        </Box>

        <Box width={200}>
          <Typography color="text.secondary" variant="small">
            Term
          </Typography>
          <Typography>$100,000</Typography>
        </Box>

        <Box width={200}>
          <Typography color="text.secondary" variant="small">
            Payment
          </Typography>
          <Typography>$100,000</Typography>
        </Box>

        <Box width={200}>
          <Typography color="text.secondary" variant="small">
            Payment Frequency
          </Typography>
          <Typography>$100,000</Typography>
        </Box>

        <Box width={200}>
          <Typography color="text.secondary" variant="small">
            Preferred Lender
          </Typography>
          <Typography>$100,000</Typography>
        </Box>
      </Stack>

      <Stack>
        <Typography color="text.secondary" variant="small">
          Priorities
        </Typography>
        <Typography>$100,000</Typography>
      </Stack>
    </Stack>
  );
};
