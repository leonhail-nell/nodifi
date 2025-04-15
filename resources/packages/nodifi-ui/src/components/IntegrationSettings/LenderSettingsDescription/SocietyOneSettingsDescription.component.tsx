import { Box, Link, Stack, Typography } from '@mui/material';

export const SocietyOneSettingsDescription = () => {
  return (
    <Stack spacing={2}>
      <Box>
        <Typography fontWeight="fontWeightBold">Send an email to Joanne Nguyen</Typography>
        <Typography>
          <Link href="mailto:joanne.nguyen@moneyme.com.au">joanne.nguyen@moneyme.com.au</Link>
        </Typography>
      </Box>
      <Stack
        marginX={1}
        paddingX={2}
        spacing={2}
        sx={(theme) => ({ borderLeft: 3, borderColor: theme.palette.grey[300] })}
      >
        <Box>
          <Typography fontWeight="fontWeightBold">Example Email:</Typography>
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
