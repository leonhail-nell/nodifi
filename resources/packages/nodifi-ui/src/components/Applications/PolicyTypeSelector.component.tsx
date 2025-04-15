import { t } from '@nodifi/i18n';
import { NodifiEnumKindsPurchase, TypeOfNodifiEnumKindsPurchase } from '@nodifi/types';
import { PurchaseParentKind } from '../../types';
import { AccordionSelector, AccordionSelectorItem } from '../common/AccordionSelector/AccordionSelector.component';

export type TypeSelectorValue = {
  kind: Partial<TypeOfNodifiEnumKindsPurchase>;
  parentKind: PurchaseParentKind;
};

export interface PolicyTypeSelectorProps {
  onSelected: (item: AccordionSelectorItem<TypeSelectorValue>) => void;
}

const policyTypes = [
  {
    id: NodifiEnumKindsPurchase.Insurance,
    label: t(`kinds:${NodifiEnumKindsPurchase.Insurance}`),
    value: {
      kind: NodifiEnumKindsPurchase.Insurance,
      parentKind: NodifiEnumKindsPurchase.Purchase,
    },
  },
  {
    id: NodifiEnumKindsPurchase.Warranty,
    label: t(`kinds:${NodifiEnumKindsPurchase.Warranty}`),
    value: {
      kind: NodifiEnumKindsPurchase.Warranty,
      parentKind: NodifiEnumKindsPurchase.Purchase,
    },
  },
] as AccordionSelectorItem<TypeSelectorValue>[];

export const PolicyTypeSelector = ({ onSelected }: PolicyTypeSelectorProps) => {
  return <AccordionSelector noChildren search={false} items={policyTypes} onClick={onSelected} collapsed />;
};
