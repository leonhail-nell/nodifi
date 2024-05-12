import { Box, Stack, Typography } from '@mui/material';

export const PlentiSettingsDescription = () => {
  return (
    <Stack spacing={1}>
      <Box>
        <Typography variant={'body2'}>Email your Plenti Asset BDM's</Typography>
        <Typography>Your BDMs will be able to provide you with your associated Partner ID.</Typography>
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
          <Typography>Hi [BDM Name]</Typography>
        </Box>
        <Box>
          <Typography>
            I am using the Nodifi Platform in my business and I would like to turn on Integrated Submissions with
            Plenti.
          </Typography>
        </Box>
        <Box>
          <Typography>Could you please provide me with my Partner ID?</Typography>
        </Box>
        <Box>
          <Typography>Regards,</Typography>
          <Typography>[Broker Name]</Typography>
        </Box>
      </Stack>
    </Stack>
  );
};
