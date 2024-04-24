import { NodifiEnumKindsReference, NodifiEnumValuesRelationship } from '@/types/enums';
import { businessNameRequiredAndExists } from '@/utils/References';
import { isValidAustralianPhoneNumber } from '@/utils/common/isValidAustralianPhoneNumber';
import { z } from 'zod';

export const baseReferenceEditorSchema = z.object({
  referenceType: z.nativeEnum(NodifiEnumKindsReference),
  relationship: z.nativeEnum(NodifiEnumValuesRelationship),
  businessName: z.string().optional(),
  contactName: z.string().min(1),
  contactPhone: z.string().refine(isValidAustralianPhoneNumber, { message: 'Invalid phone number' }),
  email: z.string().email(),
  address: z.string().min(1),
});

export const referenceEditorFormSchema = baseReferenceEditorSchema.refine(
  ({ relationship, businessName }) => businessNameRequiredAndExists(relationship, businessName),
  { message: 'Business name is required for the selected relationship', path: ['businessName'] }
);

export type ReferenceEditorSchemaType = z.infer<typeof referenceEditorFormSchema>;
