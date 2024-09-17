import { Box, Stack, Typography } from '@mui/material';

export const PlentiSettingsDescription = ({ isSecured }: { isSecured?: boolean }) => {
  return (
    <Stack spacing={2}>
      <Box>
        <Typography fontWeight="fontWeightBold">
          Email your Plenti {isSecured ? 'Asset' : 'Personal Loan'} BDMs
        </Typography>
        <Typography>Your BDMs will be able to provide you with your associated Partner ID.</Typography>
      </Box>
      <Stack
        marginX={1}
        paddingX={2}
        spacing={2}
        sx={(theme) => ({ borderLeft: 3, borderColor: theme.palette.grey[300] })}
      >
        <Box>
          <Typography fontWeight="fontWeightBold">Example Email:</Typography>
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
