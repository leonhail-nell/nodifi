import { KeyValue } from '@/components';
import { Grid } from '@mui/material';
import { memo } from 'react';

export const MotorVehicleInformation = memo((props: { security: App.Data.Applications.PurchaseData }) => {
  const { security } = props;

  return (
    <Grid container spacing={3}>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="NVIC" valueText={security.nvic} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="VIN" valueText={security.vin} />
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
        <KeyValue keyText="Body Type" valueText={security.bodyType} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Transmission" valueText={security.transmission} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Odometer" valueText={security.odometer} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Hours" valueText={security.hours} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Fuel Type" valueText={security.fuelType} />
      </Grid>
    </Grid>
  );
});
