import { KeyValue } from '@/components';
import { Box, Stack } from '@mui/material';
import currency from 'currency.js';
import { ComponentPropsWithoutRef, useMemo } from 'react';

export interface VehicleDetailsStackProps extends ComponentPropsWithoutRef<typeof Stack> {
  selectedVehicle: App.Data.GlassGuide.AutoDetailsData;
  vehicleSpec: App.Data.GlassGuide.AutoDetailsSpecificationData;
}

export const GlassGuideCardVehicleDetails = ({ selectedVehicle, vehicleSpec, ...rest }: VehicleDetailsStackProps) => {
  const vehicleRrp = useMemo(
    () => selectedVehicle && currency(selectedVehicle.rrp, { precision: 0 }).format(),
    [selectedVehicle]
  );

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
