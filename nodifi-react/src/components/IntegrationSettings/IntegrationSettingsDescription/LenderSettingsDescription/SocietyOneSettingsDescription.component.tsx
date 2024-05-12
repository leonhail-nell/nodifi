import { Box, Stack, Typography } from '@mui/material';

export const SocietyOneSettingsDescription = () => {
  return (
    <Stack spacing={1}>
      <Box>
        <Typography variant={'body2'}>Send an email to Joanne Nguyen</Typography>
        <Typography>joanne.nguyen@moneyme.com.au</Typography>
      </Box>
      <Stack
        paddingX={2}
        spacing={2}
        marginLeft={3}
        marginTop={2}
        sx={(theme) => ({ borderLeft: 2, borderColor: theme.palette.grey[300] })}
      >
        <Box>
          <Typography variant={'body2'}>Example Email:</Typography>
          <Typography>Hi Joanne,</Typography>
        </Box>
        <Box>
          <Typography>
            I aggregate through (insert aggregator name) and I use the Nodifi Platform in my business. I would like to
            turn on Integrated Submissions with Society One.
          </Typography>
        </Box>
        <Box>
          <Typography>Could you please provide me with my Partner ID, Broker ID, and API Key?</Typography>
        </Box>
        <Box>
          <Typography>Regards,</Typography>
          <Typography>[Broker Name]</Typography>
        </Box>
      </Stack>
    </Stack>
  );
};
