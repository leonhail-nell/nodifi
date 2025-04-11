import { AccordionSelectorItem } from '@/components/common';
import { PurchaseParentKind } from '@/types';
import { TypeOfNodifiEnumKindsPurchase } from '@nodifi/types';

export type TypeSelectorValue = {
  kind: Partial<TypeOfNodifiEnumKindsPurchase>;
  parentKind: PurchaseParentKind;
};

export interface SecuritiesTypeSelectorProps {
  onSelected: (item: AccordionSelectorItem<TypeSelectorValue>) => void;
}
