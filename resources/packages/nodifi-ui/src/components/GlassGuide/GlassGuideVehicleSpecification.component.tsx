import { startCase } from 'lodash';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export const GlassGuideVehicleSpecification = ({
  vehicleSpecification,
}: {
  vehicleSpecification: App.Data.GlassGuide.AutoDetailsSpecificationData;
}) => {
  return (
    <LayoutGrid
      container
      spacing={1.5}
      overflow={'auto'}
      padding={3}
      borderColor={(theme) => theme.palette.grey[300]}
      breakPoints={{ xs: 12, sm: 6 }}
    >
      {Object.entries(vehicleSpecification).map(([key, value]) => (
        <KeyValue key={key} keyText={startCase(key)} valueText={typeof value === 'object' ? value.currency : value} />
      ))}
    </LayoutGrid>
  );
};
