import { NodifiEnumKindsReference } from '@nodifi/types';
import { NodifiEnumKindsReferenceType } from '../types';

/**
 * Returns a typed Reference kind id from a string. Excluding the parent kind 6-1
 */
export const referenceKindFrom = (kind?: string): NodifiEnumKindsReferenceType => {
  switch (kind) {
    case NodifiEnumKindsReference.Accountant:
      return NodifiEnumKindsReference.Accountant;
    case NodifiEnumKindsReference.Business:
      return NodifiEnumKindsReference.Business;
    case NodifiEnumKindsReference.Landlord:
      return NodifiEnumKindsReference.Landlord;
    case NodifiEnumKindsReference.Personal:
      return NodifiEnumKindsReference.Personal;
    default:
      throw new Error(`Unknown reference kind: ${kind}`);
  }
};
