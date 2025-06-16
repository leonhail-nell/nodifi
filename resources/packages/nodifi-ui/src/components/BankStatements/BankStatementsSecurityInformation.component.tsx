import DescriptionOutlined from '@mui/icons-material/DescriptionOutlined';
import LockOutlined from '@mui/icons-material/LockOutlined';
import VpnKeyOffOutlined from '@mui/icons-material/VpnKeyOffOutlined';
import { Link, Stack, Typography } from '@mui/material';

export const BankStatementsSecurityInformation = () => {
  return (
    <Stack spacing={1}>
      <Typography variant="body2" color={'text.secondary'}>
        Secure Bank Statement Collection
      </Typography>

      <Stack direction="row" spacing={1}>
        <VpnKeyOffOutlined color="primary" />
        <Typography color={'text.secondary'}>Your login details are not stored</Typography>
      </Stack>

      <Stack direction="row" spacing={1}>
        <DescriptionOutlined color="primary" />
        <Typography color={'text.secondary'}>One time ready-only view of your bank statements</Typography>
      </Stack>

      <Stack direction="row" spacing={1}>
        <LockOutlined color="primary" />
        <Typography color={'text.secondary'}>Data is fully encrypted</Typography>
      </Stack>

      <Typography variant="small">
        We've teamed up with Illion Open Banking Solutions to bring you this service.{' '}
        <Link target="_blank" href="https://www.bankstatements.com.au/about/security">
          Learn More
        </Link>
      </Typography>
    </Stack>
  );
};
