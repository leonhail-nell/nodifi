import { Button, Stack, Typography } from '@mui/material';

interface BankStatementsCentrelinkProps {
  onSelection: (selectio0n: boolean) => void;
  individuals: string[];
}

export const BankStatementsCentrelink = ({ onSelection, individuals }: BankStatementsCentrelinkProps) => {
  return (
    <Stack spacing={4}>
      <Typography>
        As part of our assessment we also require Centrelink statements if any of the individuals requested have an
        account.
      </Typography>

      <Stack>
        {individuals.map((name, index) => (
          <Typography key={index} variant="body2">
            {name}
          </Typography>
        ))}
      </Stack>

      <Stack spacing={2}>
        <Typography variant="body2">Do you or any of the individuals have a Centrelink account?</Typography>

        <Button variant="light" onClick={() => onSelection(false)}>
          No
        </Button>

        <Button variant="contained" onClick={() => onSelection(true)}>
          Yes
        </Button>
      </Stack>
    </Stack>
  );
};
