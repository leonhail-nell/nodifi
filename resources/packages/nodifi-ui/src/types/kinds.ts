import { NodifiEnumKindsPart, TypeOfNodifiEnumKindsReference } from '@nodifi/types';

/**
 * Creates a type that removes the parent reference kind '6-1'
 */
export type NodifiEnumKindsReferenceType = Exclude<TypeOfNodifiEnumKindsReference, '6-1'>;

export type IndividualPartKind = typeof NodifiEnumKindsPart.Applicant | typeof NodifiEnumKindsPart.NonBorrowingSpouse;
