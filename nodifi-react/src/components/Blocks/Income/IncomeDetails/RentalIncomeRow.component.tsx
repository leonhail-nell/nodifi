import { KeyValue, LayoutGrid } from '@/components';

type RentalIncomeRowProps = {
  propertyAddress?: string;
};

export const RentalIncomeRow = ({ propertyAddress }: RentalIncomeRowProps) => {
  return (
    <LayoutGrid container columnSpacing={2} breakPoints={{ sm: 12 }}>
      <KeyValue keyText={'Property Address'} valueText={propertyAddress} />
    </LayoutGrid>
  );
};
