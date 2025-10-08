import { NodifiEnumKindsBusiness, NodifiEnumKindsPerson } from '@nodifi/types';

/**
 * Ensures that the provided entity parent kind ID is either a Person (4-1) or Business (5-1).
 */
export const ensurePersonOrBusinessKindId = (entityParentKindId?: string): '4-1' | '5-1' => {
  if (entityParentKindId === NodifiEnumKindsPerson.Person || entityParentKindId === NodifiEnumKindsBusiness.Business) {
    return entityParentKindId;
  }
  throw new Error(`Invalid entityParentKindId: ${entityParentKindId}`);
};
