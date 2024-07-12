import { KeyValue, LayoutGrid } from '@/components';

type AdditionalCommentsRowProps = {
  additionalComments?: string;
};

export const AdditionalCommentsRow = ({ additionalComments }: AdditionalCommentsRowProps) => {
  return (
    <LayoutGrid breakPoints={{ sm: 12 }}>
      <KeyValue keyText={'Additional Comments'} valueText={additionalComments} />
    </LayoutGrid>
  );
};
