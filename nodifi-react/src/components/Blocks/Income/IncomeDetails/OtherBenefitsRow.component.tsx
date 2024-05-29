import { KeyValue, LayoutGrid } from '@/components';

type OtherBenefitsRowProps = {
  description?: string;
};

export const OtherBenefitsRow = ({ description }: OtherBenefitsRowProps) => {
  return (
    <LayoutGrid breakPoints={{ sm: 12 }}>
      <KeyValue keyText={'Other Benefit Description / Additional Comments'} valueText={description} />
    </LayoutGrid>
  );
};
