import { AccordionSelector, AccordionSelectorItem } from '@/components';
import { AssetsAndLiabilitiesTypes } from '@/constants';
import { useCallback, useState } from 'react';

export interface AssetsAndLiabilitiesTypeSelectorProps {
  noChildren: boolean;
  onSelected: (item: AccordionSelectorItem<string>) => void;
}

export const AssetsAndLiabilitiesTypeSelector = ({ onSelected, noChildren }: AssetsAndLiabilitiesTypeSelectorProps) => {
  const [selectorItems, setSelectorItems] = useState<AccordionSelectorItem<string>[]>(AssetsAndLiabilitiesTypes);

  const handleOnClick = useCallback(
    (item: AccordionSelectorItem<string>) => {
      if (item && item.children && item.children.length > 0) {
        setSelectorItems(item.children);
      }

      onSelected(item);
    },
    [onSelected]
  );

  return <AccordionSelector items={selectorItems} onClick={handleOnClick} noChildren={noChildren} collapsed />;
};
