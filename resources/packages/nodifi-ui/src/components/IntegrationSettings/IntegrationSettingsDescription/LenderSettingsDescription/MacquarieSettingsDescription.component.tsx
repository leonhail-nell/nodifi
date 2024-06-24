import { Box, Stack, Typography } from '@mui/material';

export const MacquarieSettingsDescription = () => {
  return (
    <Stack spacing={1}>
      <Typography>
        Please email <b>leasingaccreditations@macquarie.com</b> with the subject <b>'API Integration Token Request'</b>.
      </Typography>
      <Stack
        paddingX={2}
        spacing={2}
        marginLeft={3}
        marginTop={2}
        sx={(theme) => ({ borderLeft: 2, borderColor: theme.palette.grey[300] })}
      >
        <Box>
          <Typography variant={'body2'}>Example Email:</Typography>
          <Typography>Hi Macquarie Accreditations Team,</Typography>
        </Box>
        <Box>
          <Typography>
            I am using the Nodifi Platform and its API integration. Can you please provide my API token?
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
