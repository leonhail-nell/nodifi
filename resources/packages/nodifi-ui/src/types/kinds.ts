import { TypeOfNodifiEnumKindsReference } from './enums';

/**
 * Creates a type that removes the parent reference kind '6-1'
 */
export type NodifiEnumKindsReferenceType = Exclude<TypeOfNodifiEnumKindsReference, '6-1'>;
