import { useMemo } from 'react';
import { AccordionSelectorItem } from '../../../common/AccordionSelector/AccordionSelector.component';
import { ItemSelector } from '../../../common/ItemSelector.component';

export const FeasibilityToolSelector = ({
  onSelected,
}: {
  onSelected: (tool: AccordionSelectorItem<unknown>) => void;
}) => {
  const tools = useMemo(
    () => [
      {
        id: 'statementOfPosition',
        label: 'Statement Of Position',
        value: 'statement-of-position',
      },
      {
        id: 'basCalculator',
        label: 'BAS Profit Calculator',
        value: 'business-activity-statement',
      },
      {
        id: 'propertyDevelopmentFundingWorksheet',
        label: 'Property Development Funding Worksheet',
        value: 'property-development-funding-worksheet',
      },
      {
        id: 'weightedAverageLeaseExpiry',
        label: 'Weighted Average Lease Expiry',
        value: 'weighted-average-lease-expiry',
      },
    ],
    []
  );

  return <ItemSelector items={tools} onClick={onSelected} />;
};
