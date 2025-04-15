import { referenceTypes } from '../../constants';
import { NodifiEnumKindsReferenceType } from '../../types';
import { AccordionSelectorItem } from '../common/AccordionSelector/AccordionSelector.component';
import { ItemSelector } from '../common/ItemSelector.component';

export interface ReferencesTypeSelectorProps {
  onSelected: (item: AccordionSelectorItem<NodifiEnumKindsReferenceType>) => void;
}

export const ReferencesTypeSelector = ({ onSelected }: ReferencesTypeSelectorProps) => {
  return <ItemSelector items={referenceTypes} onClick={onSelected} />;
};
