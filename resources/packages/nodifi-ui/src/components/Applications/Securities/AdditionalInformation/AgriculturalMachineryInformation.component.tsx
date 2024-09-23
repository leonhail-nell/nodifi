import { KeyValue, LayoutGrid } from '@/components';
import { memo } from 'react';

export const AgriculturalMachineryInformation = memo(
  (props: { security: App.Enablement.Data.Responses.SecurityIndexData }) => {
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
        <KeyValue keyText="Odometer" valueText={security.odometer} />
      </LayoutGrid>
    );
  }
);
