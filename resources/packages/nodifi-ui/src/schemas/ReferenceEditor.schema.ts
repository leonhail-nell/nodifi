import { NodifiEnumKindsReference, NodifiEnumValuesRelationship } from '@nodifi/types';
import { isValidAustralianPhoneNumber } from '@nodifi/utils';
import { z } from 'zod';
import { addressFieldFormSchema } from '.';

export const referenceEditorFormSchema = z
  .object({
    kindId: z.union([
      z.literal(NodifiEnumKindsReference.Accountant),
      z.literal(NodifiEnumKindsReference.Business),
      z.literal(NodifiEnumKindsReference.Landlord),
      z.literal(NodifiEnumKindsReference.Personal),
    ]),
    relationship: z.nativeEnum(NodifiEnumValuesRelationship).nullable(),
    businessName: z.string(),
    name: z.string(),
    phone: z.string().refine(isValidAustralianPhoneNumber, { message: 'Invalid phone number' }).or(z.literal('')),
    email: z.string().email().or(z.literal('')),
    address: addressFieldFormSchema.nullable(),
  })
  .superRefine((data, ctx) => {
    if (
      (data.kindId === NodifiEnumKindsReference.Business ||
        data.kindId === NodifiEnumKindsReference.Landlord ||
        data.kindId === NodifiEnumKindsReference.Personal) &&
      !data.relationship
    ) {
      ctx.addIssue({ code: z.ZodIssueCode.custom, message: 'Relationship is required', path: ['relationship'] });
    }
  });

export type ReferenceEditorSchemaType = z.infer<typeof referenceEditorFormSchema>;
