import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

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
