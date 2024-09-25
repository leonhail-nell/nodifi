import { KeyValue, LayoutGrid } from '@/components';
import { format } from 'date-fns';
import { memo } from 'react';

export const OtherEquipmentInformation = memo(
  (props: { security: App.Enablement.Data.Responses.SecurityIndexData }) => {
    const { security } = props;

    return (
      <LayoutGrid spacing={3} breakPoints={{ xs: 12, sm: 4, md: 3, lg: 2 }}>
        <KeyValue keyText="Serial Number" valueText={security.serialNumber} />
        <KeyValue keyText="Build Date" valueText={security.buildDate && format(security.buildDate, 'dd/MM/yyyy')} />
        <KeyValue keyText="Hours" valueText={security.hours} />
      </LayoutGrid>
    );
  }
);
