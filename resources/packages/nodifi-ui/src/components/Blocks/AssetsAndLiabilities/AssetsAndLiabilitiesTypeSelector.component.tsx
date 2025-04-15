import { useCallback, useState } from 'react';
import { AssetsAndLiabilitiesTypeSelectorValue, AssetsAndLiabilitiesTypes } from '../../../constants';
import {
  AccordionSelector,
  AccordionSelectorItem,
  AccordionSelectorProps,
} from '../../common/AccordionSelector/AccordionSelector.component';

export interface AssetsAndLiabilitiesTypeSelectorProps {
  noChildren: boolean;
  onSelected: AccordionSelectorProps<AssetsAndLiabilitiesTypeSelectorValue>['onClick'];
}

export const AssetsAndLiabilitiesTypeSelector = ({ onSelected, noChildren }: AssetsAndLiabilitiesTypeSelectorProps) => {
  const [selectorItems, setSelectorItems] =
    useState<AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>[]>(AssetsAndLiabilitiesTypes);

  const handleOnClick = useCallback(
    (item: AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>) => {
      if (item && item.children && item.children.length > 0) {
        setSelectorItems(item.children);
      }

      onSelected?.(item);
    },
    [onSelected]
  );

  return (
    <AccordionSelector
      items={selectorItems}
      onClick={handleOnClick}
      noChildren={noChildren}
      collapsed
      search={!noChildren}
    />
  );
};
