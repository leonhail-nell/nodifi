import { ReferenceBaseTypes } from '@/constants';
import { NodifiEnumValuesRelationship } from '@/types/enums';
import { businessNameRequiredAndExists, isValidAustralianPhoneNumber } from '@/utils';
import { z } from 'zod';

export const baseReferenceEditorSchema = z.object({
  referenceType: z.nativeEnum(ReferenceBaseTypes),
  relationship: z.nativeEnum(NodifiEnumValuesRelationship),
  businessName: z.string().optional(),
  contactName: z.string().min(1),
  contactPhone: z.string().refine(isValidAustralianPhoneNumber, { message: 'Invalid phone number' }),
  email: z.string().email(),
  address: z.string().min(1),
});

export const referenceEditorSchema = baseReferenceEditorSchema.refine(
  ({ relationship, businessName }) => businessNameRequiredAndExists(relationship, businessName),
  { message: 'Business name is required for the selected relationship', path: ['businessName'] }
);

export type ReferenceEditorSchemaType = z.infer<typeof referenceEditorSchema>;
