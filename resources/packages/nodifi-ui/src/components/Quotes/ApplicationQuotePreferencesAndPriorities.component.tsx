import { Box, Stack, Typography } from '@mui/material';

export const ApplicationQuotePreferencesAndPriorities = ({
  applicationQuote,
}: {
  applicationQuote: App.Enablement.Quotes.Data.Responses.ApplicationQuoteData;
}) => {
  return (
    <Stack spacing={2}>
      <Typography variant="h4">Preferences and Priorities</Typography>

      <Stack spacing={3} direction="row">
        <Box width={200}>
          <Typography color="text.secondary" variant="small">
            Loan Amount
          </Typography>
          <Typography>
            {applicationQuote.lenderComparison?.preferencesAndPriorities.preferences.preferredLoanAmount?.currency ??
              '-'}
          </Typography>
        </Box>

        <Box width={200}>
          <Typography color="text.secondary" variant="small">
            Term
          </Typography>
          <Typography>
            {applicationQuote.lenderComparison?.preferencesAndPriorities.preferences.preferredTerm
              ? `${applicationQuote.lenderComparison?.preferencesAndPriorities.preferences.preferredTerm} Months`
              : '-'}
          </Typography>
        </Box>

        <Box width={200}>
          <Typography color="text.secondary" variant="small">
            Payment
          </Typography>
          <Typography>
            {applicationQuote.lenderComparison?.preferencesAndPriorities.preferences.preferredPayment?.currency ?? '-'}
          </Typography>
        </Box>

        <Box width={200}>
          <Typography color="text.secondary" variant="small">
            Payment Frequency
          </Typography>
          <Typography>
            {applicationQuote.lenderComparison?.preferencesAndPriorities.preferences.preferredFrequency ?? '-'}
          </Typography>
        </Box>

        <Box width={200}>
          <Typography color="text.secondary" variant="small">
            Preferred Lender
          </Typography>
          <Typography>
            {applicationQuote.lenderComparison?.preferencesAndPriorities.preferences.preferredLender ?? '-'}
          </Typography>
        </Box>
      </Stack>

      <Stack>
        <Typography color="text.secondary" variant="small">
          Priorities
        </Typography>
        <Typography>
          {applicationQuote.lenderComparison?.preferencesAndPriorities.priorities.customerPriorities.join(', ')}
        </Typography>
        {applicationQuote.lenderComparison?.preferencesAndPriorities.priorities.otherCustomerPriorities && (
          <Typography>
            {applicationQuote.lenderComparison?.preferencesAndPriorities.priorities.otherCustomerPriorities}
          </Typography>
        )}
      </Stack>
    </Stack>
  );
};
