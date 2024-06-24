import { KeyValue } from '@/components';
import { Grid } from '@mui/material';
import { startCase } from 'lodash';

export const GlassGuideVehicleSpecification = ({
  vehicleSpecification,
}: {
  vehicleSpecification: App.Data.GlassGuide.AutoDetailsSpecificationData;
}) => {
  return (
    <Grid container spacing={1.5} overflow={'auto'} padding={3} borderColor={(theme) => theme.palette.grey[300]}>
      {Object.entries(vehicleSpecification).map(([key, value]) => (
        <Grid key={key} item xs={12} sm={6}>
          <KeyValue keyText={startCase(key)} valueText={typeof value === 'object' ? value.currency : value} />
        </Grid>
      ))}
    </Grid>
  );
};
