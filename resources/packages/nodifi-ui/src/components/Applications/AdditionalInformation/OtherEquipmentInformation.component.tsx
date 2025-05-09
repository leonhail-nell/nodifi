import { format } from 'date-fns';
import { memo } from 'react';
import { DateFormat } from '../../../constants';
import { formatNumber } from '../../../utils';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

export const OtherEquipmentInformation = memo(
  (props: { security: App.Enablement.Data.Responses.SecurityIndexData }) => {
    const { security } = props;

    return (
      <LayoutGrid spacing={3} breakPoints={{ xs: 12, sm: 4, md: 3, lg: 2 }}>
        <KeyValue keyText="Serial Number" valueText={security.serialNumber} />
        <KeyValue
          keyText="Build Date"
          valueText={security.buildDate && format(security.buildDate, DateFormat.MONTH_YEAR)}
        />
        <KeyValue keyText="Hours" valueText={formatNumber({ value: security.hours })} />
      </LayoutGrid>
    );
  }
);
