import { Stack, Typography } from '@mui/material';

export const AmortisationCalculatorDisclaimer = () => {
  return (
    <Stack>
      <Typography variant={'small'}>
        <strong>Disclaimer:</strong>
      </Typography>
      <Typography variant={'small'}>
        Although care has been taken when creating this calculator we do not encourage you to rely on it’s accuracy for
        for the basis of any advice from the data presented. Please refer to the loan and repayment details provided by
        the lender for accurate data.
      </Typography>
    </Stack>
  );
};
