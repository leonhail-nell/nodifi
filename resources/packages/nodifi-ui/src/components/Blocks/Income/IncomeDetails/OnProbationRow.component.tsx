import { KeyValue, LayoutGrid } from '@/components';

export type OnProbationRowProps = {
  onProbation: boolean | null;
};

export const OnProbationRow = ({ onProbation }: OnProbationRowProps) => {
  return (
    <LayoutGrid breakPoints={{ sm: 12 }}>
      <KeyValue keyText={'On Probation'} valueText={onProbation === null ? '' : onProbation ? 'Yes' : 'No'} />
    </LayoutGrid>
  );
};
