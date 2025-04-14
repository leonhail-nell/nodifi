import { AccordionSelector, AccordionSelectorItem } from '@/components';
import { t } from '@nodifi/i18n';
import { NodifiEnumKindsPurchase } from '@nodifi/types';
import { PolicyTypeSelectorProps, TypeSelectorValue } from './PolicyTypeSelector.types';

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
