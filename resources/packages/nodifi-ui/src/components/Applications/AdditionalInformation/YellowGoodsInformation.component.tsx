import { KeyValue, LayoutGrid } from '@/components';
import { format } from 'date-fns';
import { memo } from 'react';

export const YellowGoodsInformation = memo((props: { security: App.Enablement.Data.Responses.SecurityIndexData }) => {
  const { security } = props;

  return (
    <LayoutGrid spacing={3} breakPoints={{ xs: 12, sm: 4, md: 3, lg: 2 }}>
      <KeyValue keyText="Serial Number" valueText={security.serialNumber} />
      <KeyValue keyText="Engine Number" valueText={security.engineNumber} />
      <KeyValue keyText="Registration Number" valueText={security.registrationNumber} />
      <KeyValue keyText="Registration State" valueText={security.registrationState} />
      <KeyValue keyText="Build Date" valueText={security.buildDate && format(security.buildDate, 'dd/MM/yyyy')} />
      <KeyValue
        keyText="Compliance Date"
        valueText={security.complianceDate && format(security.complianceDate, 'dd/MM/yyyy')}
      />
      <KeyValue keyText="Colour" valueText={security.colour} />
      <KeyValue keyText="Hours" valueText={security.hours} />
    </LayoutGrid>
  );
});
