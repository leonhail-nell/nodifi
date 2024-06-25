import { AccordionSelectorItem, ItemSelector } from '@/components';
import { NodifiEnumKindsReferenceType } from '@/types';
import { NodifiEnumKindsReference } from '@/types/enums';
import { t } from 'i18next';
import { useMemo } from 'react';

export interface ReferencesTypeSelectorProps {
  onSelected: (item: AccordionSelectorItem<NodifiEnumKindsReferenceType>) => void;
}

export const ReferencesTypeSelector = ({ onSelected }: ReferencesTypeSelectorProps) => {
  const referenceTypes = useMemo(
    () => [
      {
        id: NodifiEnumKindsReference.Accountant,
        label: t(NodifiEnumKindsReference.Accountant, { ns: 'kinds' }),
        value: NodifiEnumKindsReference.Accountant,
      },
      {
        id: NodifiEnumKindsReference.Business,
        label: t(NodifiEnumKindsReference.Business, { ns: 'kinds' }),
        value: NodifiEnumKindsReference.Business,
      },
      {
        id: NodifiEnumKindsReference.Landlord,
        label: t(NodifiEnumKindsReference.Landlord, { ns: 'kinds' }),
        value: NodifiEnumKindsReference.Landlord,
      },
      {
        id: NodifiEnumKindsReference.Personal,
        label: t(NodifiEnumKindsReference.Personal, { ns: 'kinds' }),
        value: NodifiEnumKindsReference.Personal,
      },
    ],
    []
  );

  return <ItemSelector items={referenceTypes} onClick={onSelected} />;
};
