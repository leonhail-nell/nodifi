import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';

export type BusinessIncomeSituationRowProps = {
  incomeSituation: string | null;
  reportingPeriod: string | null;
  revenue?: string;
  depreciation?: string;
  profitBeforeTax?: string;
};

export const BusinessIncomeSituationRow = ({
  incomeSituation,
  reportingPeriod,
  revenue,
  depreciation,
  profitBeforeTax,
}: BusinessIncomeSituationRowProps) => {
  return (
    <LayoutGrid columnSpacing={2} breakPoints={{ sm: 4, md: 2 }}>
      <KeyValue keyText={'Income Situation'} valueText={incomeSituation} />

      <KeyValue keyText={'Reporting Period'} valueText={reportingPeriod} />

      <KeyValue keyText={'Revenue'} valueText={revenue} />

      <KeyValue keyText={'Depreciation'} valueText={depreciation} />

      <LayoutGridItem breakPoints={{ sm: 4 }}>
        <KeyValue keyText={'Profit Before Tax (Annual)'} valueText={profitBeforeTax} />
      </LayoutGridItem>
    </LayoutGrid>
  );
};
