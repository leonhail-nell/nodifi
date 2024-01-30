import { AccordionSelectorItem } from '@/components/common';
import { TypeOfReferenceBaseTypes } from '@/types';

export interface ReferencesTypeSelectorProps {
  onSelected: (item: AccordionSelectorItem<TypeOfReferenceBaseTypes>) => void;
}
