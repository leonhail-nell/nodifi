import { Stack, Typography } from '@mui/material';

export const NowFinanceSettingsDescription = () => {
  return (
    <Stack spacing={1}>
      <Typography color={'text.primary'}>
        Please email <b>api@nodifi.com.au</b> with the following information.
      </Typography>
      <Typography color={'text.secondary'}>Name of your aggregator</Typography>
      <Typography color={'text.secondary'}>Your name as listed in your accreditation</Typography>
      <Typography color={'text.primary'}>
        Please set the subject of the email as <b>Now Finance Integration Request</b>
      </Typography>
    </Stack>
  );
};
