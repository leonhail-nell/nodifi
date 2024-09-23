import { AccordionSelectorItem } from '@/components/common';
import { PurchaseParentKind } from '@/types';
import { TypeOfNodifiEnumKindsPurchase } from '@/types/enums';

export type TypeSelectorValue = {
  kind: Partial<TypeOfNodifiEnumKindsPurchase>;
  parentKind: PurchaseParentKind;
};

export interface SecuritiesTypeSelectorProps {
  onSelected: (item: AccordionSelectorItem<TypeSelectorValue>) => void;
}
