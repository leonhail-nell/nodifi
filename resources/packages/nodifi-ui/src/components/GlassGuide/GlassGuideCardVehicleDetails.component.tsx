import { Box, Stack } from '@mui/material';
import { ComponentPropsWithoutRef, useMemo } from 'react';
import { KeyValue } from '../common/KeyValue.component';

export interface VehicleDetailsStackProps extends ComponentPropsWithoutRef<typeof Stack> {
  selectedVehicle: App.Data.GlassGuide.AutoDetailsData;
  vehicleSpec: App.Data.GlassGuide.AutoDetailsSpecificationData;
}

export const GlassGuideCardVehicleDetails = ({ selectedVehicle, vehicleSpec, ...rest }: VehicleDetailsStackProps) => {
  const vehicleRrp = useMemo(() => selectedVehicle && selectedVehicle.rrp.currency, [selectedVehicle]);

  return (
    <Stack {...rest}>
      <Box>
        <KeyValue keyText={'Manufacturer'} valueText={vehicleSpec?.manufacturerName} />
      </Box>
      <Box>
        <KeyValue keyText={'Model'} valueText={vehicleSpec?.familyName} />
      </Box>
      <Box>
        <KeyValue keyText={'NVIC'} valueText={selectedVehicle?.nvic} />
      </Box>
      <Box>
        <KeyValue keyText={'RRP'} valueText={vehicleRrp} />
      </Box>
    </Stack>
  );
};
