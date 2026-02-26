import { startCase } from 'lodash';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export const AutograbVehicleSpecification = ({ vehicle }: { vehicle: App.Autograb.Data.VehicleData }) => {
  return (
    <LayoutGrid
      container
      spacing={1.5}
      overflow={'auto'}
      padding={3}
      borderColor={(theme) => theme.palette.grey[300]}
      breakPoints={{ xs: 12, sm: 6 }}
    >
      {Object.entries(vehicle)
        .filter(([, value]) => !Array.isArray(value))
        .map(([key, value]) => (
          <KeyValue
            key={key}
            keyText={startCase(key)}
            valueText={value !== null && value !== undefined ? String(value) : '-'}
          />
        ))}
    </LayoutGrid>
  );
};
