import { KeyValue, LayoutGrid, LayoutGridItem } from '@/components';

type IncomeAmountAndPeriodRowProps = {
  period: string | null;
  amount?: string;
};

export const IncomeAmountAndPeriodRow = ({ amount, period }: IncomeAmountAndPeriodRowProps) => {
  return (
    <LayoutGrid columnSpacing={2} breakPoints={{ sm: 6, md: 2 }}>
      <KeyValue keyText={'Income Amount'} valueText={amount} />

      <LayoutGridItem breakPoints={{ sm: 6, md: 10 }}>
        <KeyValue keyText={'Income Period'} valueText={period} />
      </LayoutGridItem>
    </LayoutGrid>
  );
};
