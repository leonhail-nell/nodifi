import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import LockOutlined from '@mui/icons-material/LockOutlined';
import VpnKeyOffOutlined from '@mui/icons-material/VpnKeyOffOutlined';
import { Box, Button, Link, Stack, Typography } from '@mui/material';

interface BankStatementsBeginProps {
  onBegin: () => void;
  individuals: string[];
  businesses: string[];
}

export const BankStatementsBegin = ({ onBegin, individuals, businesses }: BankStatementsBeginProps) => {
  return (
    <Stack spacing={4}>
      {businesses.length > 0 ? (
        <Typography>Please include all bank accounts for the entity listed below.</Typography>
      ) : (
        <Typography>
          Please include all bank accounts for the individuals listed below, this should include all accounts where they
          are a joint account holder.
        </Typography>
      )}

      <Stack>
        {individuals.map((name, index) => (
          <Typography key={index} variant="body2">
            {name}
          </Typography>
        ))}
        {businesses.map((name, index) => (
          <Typography key={index} variant="body2">
            {name}
          </Typography>
        ))}
      </Stack>

      <Box textAlign="center">
        <Button variant="contained" onClick={onBegin}>
          Start Statement Collection
        </Button>
      </Box>

      <Stack spacing={1}>
        <Typography variant="body2" sx={{ opacity: 0.6 }}>
          Secure Bank Statement Collection
        </Typography>

        <Stack direction="row" spacing={1}>
          <VpnKeyOffOutlined color="primary" />
          <Typography sx={{ opacity: 0.6 }}>Your login details are not stored</Typography>
        </Stack>

        <Stack direction="row" spacing={1}>
          <DescriptionOutlined color="primary" />
          <Typography sx={{ opacity: 0.6 }}>One time ready-only view of your bank statements</Typography>
        </Stack>

        <Stack direction="row" spacing={1}>
          <LockOutlined color="primary" />
          <Typography sx={{ opacity: 0.6 }}>Data is fully encrypted</Typography>
        </Stack>

        <Typography variant="small">
          We've teamed up with Illion Open Banking Solutions to bring you this service.{' '}
          <Link target="_blank" href="https://www.bankstatements.com.au/about/security">
            Learn More
          </Link>
        </Typography>
      </Stack>
    </Stack>
  );
};
