import { Box, Stack, Typography } from '@mui/material';

export const FinanceOneSettingsDescription = () => {
  return (
    <Stack spacing={2}>
      <Typography>Your BDM will be able to provide you with your broker ID.</Typography>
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
            I am using the Nodifi Platform in my business and I would like to submit to Finance One via API integration.
          </Typography>
        </Box>
        <Box>
          <Typography>
            Can you please provide my Finance One Broker ID and confirm which aggregator I belong to?
          </Typography>
        </Box>
        <Box>
          <Typography>Regards,</Typography>
          <Typography>[Broker Name]</Typography>
        </Box>
      </Stack>
    </Stack>
  );
};
