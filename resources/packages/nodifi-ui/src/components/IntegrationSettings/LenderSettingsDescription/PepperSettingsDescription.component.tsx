import { Box, Stack, Typography } from '@mui/material';

export const PepperSettingsDescription = () => {
  return (
    <Stack spacing={2}>
      <Box>
        <Typography fontWeight="fontWeightBold">Please email your Pepper BDM</Typography>
        <Typography>Your Pepper BDM will be able to provide you with your Merchant ID.</Typography>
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
            Pepper.
          </Typography>
        </Box>
        <Box>
          <Typography>Could you please provide me with my Merchant ID?</Typography>
        </Box>
        <Box>
          <Typography>Regards,</Typography>
          <Typography>[Broker Name]</Typography>
        </Box>
      </Stack>
    </Stack>
  );
};
