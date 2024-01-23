import { GroupedReferenceType, ReferenceBaseTypes } from '@/constants';

export type KeyOfReferenceBaseTypes = keyof typeof ReferenceBaseTypes;
export type TypeOfReferenceBaseTypes = (typeof ReferenceBaseTypes)[KeyOfReferenceBaseTypes];

export type KeyOfGroupedReferenceType = keyof typeof GroupedReferenceType;
export type TypeOfGroupedReferenceType = (typeof GroupedReferenceType)[KeyOfGroupedReferenceType];
