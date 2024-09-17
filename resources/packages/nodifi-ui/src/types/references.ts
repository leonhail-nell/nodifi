import { ReferenceBaseTypes } from '@/constants';

export type KeyOfReferenceBaseTypes = keyof typeof ReferenceBaseTypes;
export type TypeOfReferenceBaseTypes = (typeof ReferenceBaseTypes)[KeyOfReferenceBaseTypes];
