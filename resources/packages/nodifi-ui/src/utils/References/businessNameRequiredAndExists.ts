import { NodifiEnumValuesRelationship } from '@/types/enums';

/**
 * Checks if the business name is required based on the relationship and if it exists.
 * @param relationship - The relationship value.
 * @param businessName - The business name value (optional).
 * @returns A boolean indicating if the business name is required and exists.
 */
export const businessNameRequiredAndExists = (relationship?: string, businessName?: string) => {
  const businessNameRequiredRelationships: string[] = [
    NodifiEnumValuesRelationship.Trade,
    NodifiEnumValuesRelationship.WorkColleague,
    NodifiEnumValuesRelationship.LandlordREAgent,
    NodifiEnumValuesRelationship.Accountant,
  ];

  if (!relationship) {
    return false;
  }

  if (!businessNameRequiredRelationships.includes(relationship)) {
    return true;
  }

  return !!businessName;
};
