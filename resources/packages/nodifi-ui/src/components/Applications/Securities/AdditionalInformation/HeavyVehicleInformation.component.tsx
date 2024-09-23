import { KeyValue, LayoutGrid } from '@/components';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { itemDoesNotExist } from '@/utils';
import { memo } from 'react';

export const HeavyVehicleInformation = memo((props: { security: App.Enablement.Data.Responses.SecurityIndexData }) => {
  const { security } = props;

  return (
    <LayoutGrid spacing={3} breakPoints={{ xs: 12, sm: 4, md: 3, lg: 2 }}>
      <KeyValue keyText="VIN" valueText={security.vin} />
      <KeyValue keyText="Engine Number" valueText={security.engineNumber} />
      <KeyValue keyText="Registration Number" valueText={security.registrationNumber} />
      <KeyValue keyText="Registration State" valueText={security.registrationState} />
      <KeyValue keyText="Build Date" valueText={security.buildDate} />
      <KeyValue keyText="Compliance Date" valueText={security.complianceDate} />
      <KeyValue keyText="Colour" valueText={security.colour} />

      {itemDoesNotExist([NodifiEnumKindsPurchase.TrailerTruck], security.kind?.id) && (
        <KeyValue keyText="Transmission" valueText={security.transmission} />
      )}

      <KeyValue keyText="Odometer" valueText={security.odometer} />
      <KeyValue keyText="Fuel Type" valueText={security.fuelType} />
    </LayoutGrid>
  );
});
