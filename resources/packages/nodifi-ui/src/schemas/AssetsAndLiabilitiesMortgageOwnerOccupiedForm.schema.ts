import { NodifiEnumKindsBusiness, NodifiEnumKindsPerson } from '@/types/enums';
import { z } from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';

export const assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema = z.object({
  assignedTo: z.array(z.string()).min(1, { message: 'Assigned to is required' }),
  assignedToKind: z.union([z.literal(NodifiEnumKindsPerson.Person), z.literal(NodifiEnumKindsBusiness.Business)]),
  value: z.string(),
  ownedOutright: z.boolean().nullable(),
  address: addressFieldFormSchema.nullable(),
  liabilities: z.array(
    z.object({
      id: z.string().optional(),
      amountOwing: z.string(),
      amountFinanced: z.string(),
      financialInstitution: z.string().nullable(),
      otherInstitution: z.string(),
      toBePaidOut: z.boolean().nullable(),
      paymentAmount: z.string(),
      paymentFrequency: z.string().nullable(),
    })
  ),
});

export type AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType = z.infer<
  typeof assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema
>;
