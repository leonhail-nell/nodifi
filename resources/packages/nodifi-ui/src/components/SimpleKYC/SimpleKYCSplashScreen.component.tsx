import { Box, Button, Grid, Stack, Typography } from '@mui/material';
import { LenderResultsLogo } from '../../constants';
import { PageContainer } from '../common/Page/PageContainer.component';

export const SimpleKYCSplashScreen = () => {
  return (
    <PageContainer>
      <Stack direction="column" spacing={6}>
        <Box
          component="img"
          sx={{
            maxWidth: '270px',
            justifySelf: 'center',
          }}
          src={LenderResultsLogo['simplekyc']}
          alt="SKYC Logo"
        />
        <Stack direction="column" spacing={2}>
          <Typography variant="h2">Welcome to SKYC!</Typography>
          <Typography variant="h3" sx={{ color: (theme) => theme.palette.text.disabled }}>
            No integration credentials found.
          </Typography>
        </Stack>

        <Box sx={{ width: '100%' }}>
          <Grid container rowSpacing={4} columnSpacing={4}>
            <Grid size={{ sm: 12, md: 6 }}>
              <Stack direction="column" spacing={2} sx={{ marginBottom: 4 }}>
                <Typography variant="h2">What is SimpleKYC?</Typography>
                <Typography variant="body1">
                  Simple KYC is used to generate a real-time Ultimate Beneficial Ownership and Due Diligence report to
                  address you AML/CTF obligations. With a built in Document Reader you can also upload Trust Deeds to
                  have the tool assist with the information extraction and automate the construction of the ownership
                  diagram. You can also push this data into an application to save re-keying information.
                  <br />
                  <br />
                  Speak to your BDM today for a demo!
                </Typography>
              </Stack>
              <Button variant="contained" size="large" color="primary" href="/settings/integrations">
                Integration Settings
              </Button>
            </Grid>
            <Grid size={{ sm: 12, md: 6 }}>
              <Stack direction="column" spacing={2}>
                <Typography variant="h2">How to subscribe</Typography>
                <Typography variant="body1">
                  Email you LMG Asset Finance state manager to obtain your SimpleKYC credentials.
                  <br />
                  <br />
                  Once you have your personal API Credentials, please input them to the Nodifi credential system. You
                  will then be able to use their tool.
                </Typography>
              </Stack>
            </Grid>
          </Grid>
        </Box>
      </Stack>
    </PageContainer>
  );
};
