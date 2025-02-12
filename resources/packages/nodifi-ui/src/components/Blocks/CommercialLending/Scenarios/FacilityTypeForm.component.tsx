import { AccordionSelector } from '@/components/common';
import { SaveScenarioFacilitySchemaType } from '@/schemas';
import { EnumsCommercialLendingFacilityType } from '@/types/enums';
import { t } from 'i18next';
import { useFormContext } from 'react-hook-form';

export const FacilityTypeForm = () => {
  const { setValue } = useFormContext<SaveScenarioFacilitySchemaType>();

  return (
    <AccordionSelector
      items={[
        {
          id: EnumsCommercialLendingFacilityType.New,
          label: t(EnumsCommercialLendingFacilityType.New, { ns: 'commercialScenarioFacilityTypes' }),
          value: EnumsCommercialLendingFacilityType.New,
        },
        {
          id: EnumsCommercialLendingFacilityType.Existing,
          label: t(EnumsCommercialLendingFacilityType.Existing, { ns: 'commercialScenarioFacilityTypes' }),
          value: EnumsCommercialLendingFacilityType.Existing,
        },
        {
          id: EnumsCommercialLendingFacilityType.ExistingToBeUpdated,
          label: t(EnumsCommercialLendingFacilityType.ExistingToBeUpdated, { ns: 'commercialScenarioFacilityTypes' }),
          value: EnumsCommercialLendingFacilityType.ExistingToBeUpdated,
        },
        {
          id: EnumsCommercialLendingFacilityType.ExistingToBePaidOut,
          label: t(EnumsCommercialLendingFacilityType.ExistingToBePaidOut, { ns: 'commercialScenarioFacilityTypes' }),
          value: EnumsCommercialLendingFacilityType.ExistingToBePaidOut,
        },
      ]}
      onClick={(item) => setValue('type', item.value)}
      noChildren
      search={false}
    />
  );
};
