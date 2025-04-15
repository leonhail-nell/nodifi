import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

interface AssetDetailsCardProps {
  assetType?: string;
  assetSubType?: string;
  electricVehicle?: string;
  vendorType?: string;
  assetCondition?: string;
  assetYear?: string;
  nvic?: string;
}

export function AssetDetailsCard({
  assetType,
  assetSubType,
  electricVehicle,
  vendorType,
  assetCondition,
  assetYear,
  nvic,
}: AssetDetailsCardProps) {
  return (
    <LayoutGrid container spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
      <KeyValue keyText={'Asset Type'} valueText={assetType || '-'} />
      <KeyValue keyText={'Sub-Type'} valueText={assetSubType || '-'} />
      <KeyValue keyText={'Electric Vehicle'} valueText={electricVehicle || '-'} />
      <KeyValue keyText={'Vendor Type'} valueText={vendorType || '-'} />
      <KeyValue keyText={'Asset Condition'} valueText={assetCondition || '-'} />
      <KeyValue keyText={'Asset Year'} valueText={assetYear || '-'} />
      <KeyValue keyText={'NVIC'} valueText={nvic?.toUpperCase() || '-'} />
    </LayoutGrid>
  );
}
