import { KeyValue } from '@/components';
import { Grid } from '@mui/material';
import { memo } from 'react';

export const YellowGoodsInformation = memo((props: { security: App.Data.Applications.PurchaseData }) => {
  const { security } = props;

  return (
    <Grid container spacing={3}>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Serial Number" valueText={security.serialNumber} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Engine Number" valueText={security.engineNumber} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Registration Number" valueText={security.registrationNumber} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Registration State" valueText={security.registrationState} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Build Date" valueText={security.buildDate} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Compliance Date" valueText={security.complianceDate} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Colour" valueText={security.colour} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Hours" valueText={security.hours} />
      </Grid>
    </Grid>
  );
});
