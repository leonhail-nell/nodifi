import { KeyValue, LayoutGrid } from '@/components';

type SelfEmployedRowProps = {
  gstRegistered?: string | null;
  natureOfBusiness?: string;
};

export const SelfEmployedRow = ({ gstRegistered, natureOfBusiness }: SelfEmployedRowProps) => {
  return (
    <LayoutGrid columnSpacing={2} breakPoints={{ sm: 12, md: 6 }}>
      <KeyValue keyText={'GST Registered'} valueText={gstRegistered} />

      <KeyValue keyText={'Nature of Business'} valueText={natureOfBusiness} />
    </LayoutGrid>
  );
};
