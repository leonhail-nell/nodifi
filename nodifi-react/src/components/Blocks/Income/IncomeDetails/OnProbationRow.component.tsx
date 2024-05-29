import { KeyValue, LayoutGrid } from '@/components';

export type OnProbationRowProps = {
  onProbation?: string;
};

export const OnProbationRow = ({ onProbation }: OnProbationRowProps) => {
  return (
    <LayoutGrid breakPoints={{ sm: 12 }}>
      <KeyValue keyText={'On Probation'} valueText={onProbation} />
    </LayoutGrid>
  );
};
