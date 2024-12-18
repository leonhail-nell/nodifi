import { AccordionSelectorItem, ItemSelector } from '@/components';
import { referenceTypes } from '@/constants';
import { NodifiEnumKindsReferenceType } from '@/types';

export interface ReferencesTypeSelectorProps {
  onSelected: (item: AccordionSelectorItem<NodifiEnumKindsReferenceType>) => void;
}

export const ReferencesTypeSelector = ({ onSelected }: ReferencesTypeSelectorProps) => {
  return <ItemSelector items={referenceTypes} onClick={onSelected} />;
};
