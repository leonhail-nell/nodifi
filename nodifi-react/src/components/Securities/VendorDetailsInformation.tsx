import { KeyValue } from '@/components';
import { Box, Grid, Stack, Typography } from '@mui/material';
import { memo } from 'react';

export const VendorDetailsInformation = memo((props: { security: App.Data.Applications.PurchaseData }) => {
  const { security } = props;

  return (
    <Stack direction={'column'}>
      <Box mb={1}>
        <Typography variant="body2">Vendor Details</Typography>
      </Box>
      <Grid container spacing={3}>
        <Grid item xs={12} sm={2}>
          <KeyValue keyText="Name" valueText={security.vendorName} />
        </Grid>
        <Grid item xs={12} sm={2}>
          <KeyValue keyText="Number" valueText={security.vendorPhone} />
        </Grid>
        <Grid item xs={12} sm={2}>
          <KeyValue keyText="Email" valueText={security.vendorEmail} />
        </Grid>
      </Grid>
    </Stack>
  );
});
