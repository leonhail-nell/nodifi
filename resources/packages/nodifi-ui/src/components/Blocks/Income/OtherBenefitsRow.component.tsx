import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

type OtherBenefitsRowProps = {
  description?: string;
};

export const OtherBenefitsRow = ({ description }: OtherBenefitsRowProps) => {
  return (
    <LayoutGrid breakPoints={{ sm: 12 }}>
      <KeyValue keyText={'Other Benefit Description'} valueText={description} />
    </LayoutGrid>
  );
};
