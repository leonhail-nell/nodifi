import { EnumsLenderSlug } from '@nodifi/types';
import { useMemo } from 'react';
import { DEFAULT_INDEX, Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { DataGroup, GroupItem } from '../../../Tables/DataGroup.component';
import { LenderKnowledgeComparisonFilter } from '../LenderKnowledgeComparisonFilter.component';

export const LenderKnowledgeComparisonDrawer = ({
  quoteResults,
  parsedLenders,
}: {
  quoteResults: App.Data.Quotes.ResultData[];
  parsedLenders: GroupItem[];
}) => {
  const [, closeLenderKnowledge, lenderKnowledgeIsOpen] = useModal(Modal.LenderKnowledgeComparisonDrawer);

  const filteredLenders = useMemo(
    () =>
      parsedLenders.map((lender) => {
        const isLender = Object.keys(EnumsLenderSlug).find((key) =>
          key.replaceAll('-', '').toLocaleLowerCase().includes(lender.name.replaceAll(' ', '').toLocaleLowerCase())
        );

        return {
          ...lender,
          quoteStatus: isLender
            ? quoteResults.some((quote) =>
                quote.lenderSlug.replaceAll('-', '').includes(lender.name.replaceAll(' ', '').toLocaleLowerCase())
              )
            : null,
        };
      }),
    [parsedLenders, quoteResults]
  );

  return (
    <BaseDrawer
      title={'Compare Knowledge'}
      open={lenderKnowledgeIsOpen}
      onClose={closeLenderKnowledge}
      secondaryAction={{
        text: 'Close',
        onClick: closeLenderKnowledge,
        buttonProps: {
          variant: 'light',
        },
      }}
      PaperProps={{
        sx: {
          overflow: 'hidden',
          width: { xs: '100%', sm: '100%', md: '100%', lg: '90%', xl: '90%' },
        },
      }}
    >
      <DataGroup
        keys={Object.keys(parsedLenders[DEFAULT_INDEX]?.items || [])}
        data={filteredLenders}
        filter={LenderKnowledgeComparisonFilter}
        isQuote
      />
    </BaseDrawer>
  );
};
