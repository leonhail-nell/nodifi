import { AccordionSelectorItem, ItemSelector } from '@/components/common';
import { useMemo } from 'react';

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
        label: 'Business Activity Statement',
        value: 'business-activity-statement',
      },
    ],
    []
  );

  return <ItemSelector items={tools} onClick={onSelected} />;
};
