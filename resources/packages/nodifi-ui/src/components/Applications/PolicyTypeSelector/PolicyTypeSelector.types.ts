import { AccordionSelectorItem } from '@/components';
import { PurchaseParentKind } from '@/types';
import { TypeOfNodifiEnumKindsPurchase } from '@nodifi/types';

export type TypeSelectorValue = {
  kind: Partial<TypeOfNodifiEnumKindsPurchase>;
  parentKind: PurchaseParentKind;
};

export interface PolicyTypeSelectorProps {
  onSelected: (item: AccordionSelectorItem<TypeSelectorValue>) => void;
}
