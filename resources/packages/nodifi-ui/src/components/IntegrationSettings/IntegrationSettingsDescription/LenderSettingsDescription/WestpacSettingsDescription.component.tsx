import { Box, Stack, Typography } from '@mui/material';

export const WestpacSettingsDescription = () => {
  return (
    <Stack spacing={1}>
      <Box>
        <Typography color={'text.primary'}>
          Please email <b>api@nodifi.com.au</b> with the following information.
        </Typography>
        <Typography variant={'caption'} color={'text.secondary'}>
          Name of your aggregator
        </Typography>
        <Typography variant={'caption'} color={'text.secondary'}>
          Your name as listed in your accreditation
        </Typography>
        <Typography variant={'caption'} color={'text.secondary'}>
          Your email
        </Typography>
      </Box>
      <Typography color={'text.primary'}>
        Please set the subject of the email as <b>Westpac Integration Request</b>
      </Typography>
    </Stack>
  );
};
