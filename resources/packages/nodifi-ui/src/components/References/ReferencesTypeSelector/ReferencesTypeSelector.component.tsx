import { ItemSelector, ReferencesTypeSelectorProps } from '@/components';
import { ReferenceBaseTypes } from '@/constants';
import { useMemo } from 'react';

export const ReferencesTypeSelector = ({ onSelected }: ReferencesTypeSelectorProps) => {
  const referenceTypes = useMemo(
    () => [
      {
        id: ReferenceBaseTypes.Accountant,
        label: ReferenceBaseTypes.Accountant,
        value: ReferenceBaseTypes.Accountant,
      },
      {
        id: ReferenceBaseTypes.Business,
        label: ReferenceBaseTypes.Business,
        value: ReferenceBaseTypes.Business,
      },
      {
        id: ReferenceBaseTypes.Landlord,
        label: ReferenceBaseTypes.Landlord,
        value: ReferenceBaseTypes.Landlord,
      },
      {
        id: ReferenceBaseTypes.Personal,
        label: ReferenceBaseTypes.Personal,
        value: ReferenceBaseTypes.Personal,
      },
    ],
    []
  );

  return <ItemSelector items={referenceTypes} onClick={onSelected} />;
};
