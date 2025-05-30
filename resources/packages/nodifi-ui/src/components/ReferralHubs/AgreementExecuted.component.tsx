import { Box, Button, Stack, Typography } from '@mui/material';

interface AgreementExecutedProps {
  logoPath?: string;
  hubName?: string;
  onViewAgreement: () => void;
}

export const AgreementExecuted = ({ logoPath, hubName, onViewAgreement }: AgreementExecutedProps) => {
  return (
    <Stack spacing={6} alignItems={'start'} my={2}>
      <Box component={'img'} maxHeight={40} src={logoPath || ''} alt={`referralHub-${hubName}`} loading={'lazy'} />
      <Stack spacing={1}>
        <Typography variant={'h4'}>Your referral agreement with {hubName} has been activated.</Typography>
        This destination is now available when creating a new referral.
      </Stack>
      <Button variant={'contained'} color={'primary'} size={'large'} onClick={onViewAgreement}>
        View Agreement
      </Button>
    </Stack>
  );
};
