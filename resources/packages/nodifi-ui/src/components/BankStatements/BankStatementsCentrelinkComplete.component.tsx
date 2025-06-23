import { Button, Stack, Typography } from '@mui/material';

interface BankStatementsCentrelinkCompleteProps {
  individuals: string[];
  isPrimarySubmitted?: boolean;
  onSelection: (selection: boolean) => void;
}

export const BankStatementsCentrelinkComplete = ({
  individuals,
  isPrimarySubmitted,
  onSelection,
}: BankStatementsCentrelinkCompleteProps) => {
  return (
    <Stack spacing={2}>
      <Typography variant="h3">Thank You!</Typography>

      {individuals.length > 1 && !isPrimarySubmitted ? (
        <Stack spacing={2}>
          <Typography>We have successfully retrieved your Centrelink statement.</Typography>
          <Typography>Do you need to collect Centrelink data for the second individual?</Typography>
          <Button variant="light" onClick={() => onSelection(false)}>
            No
          </Button>
          <Button variant="contained" onClick={() => onSelection(true)}>
            Yes
          </Button>
        </Stack>
      ) : (
        <Stack spacing={2}>
          <Typography>We have successfully retrieved your Centrelink statement.</Typography>
          <Typography>You can continue to the bank statement step.</Typography>
          <Button variant="contained" onClick={() => onSelection(false)}>
            Continue
          </Button>
        </Stack>
      )}
    </Stack>
  );
};
