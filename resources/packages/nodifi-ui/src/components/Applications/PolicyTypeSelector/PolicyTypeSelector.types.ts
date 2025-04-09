import { AccordionSelectorItem } from '@/components';
import { PurchaseParentKind } from '@/types';
import { TypeOfNodifiEnumKindsPurchase } from '@/types/enums';

export type TypeSelectorValue = {
  kind: Partial<TypeOfNodifiEnumKindsPurchase>;
  parentKind: PurchaseParentKind;
};

export interface PolicyTypeSelectorProps {
  onSelected: (item: AccordionSelectorItem<TypeSelectorValue>) => void;
}
