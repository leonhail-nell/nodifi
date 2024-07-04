import { NodifiEnumKindsLiability } from '@/types/enums';
import { z } from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';

export const assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema = z.object({
  assignTo: z.array(z.string()).min(1, { message: 'Assigned to is required' }),
  assetDetails: z.object({
    kind: z.string(),
    assetValue: z.string(),
    ownedOutright: z.boolean().nullable(),
    address: addressFieldFormSchema,
  }),
  liabilityDetails: z.array(
    z.object({
      kind: z.literal(NodifiEnumKindsLiability.MortgageOwnerOccupied),
      description: z.string(),
      amountOwing: z.string(),
      creditLimit: z.string(),
      amountFinanced: z.string(),
      financialInstitution: z.string().nullable(),
      otherInstitution: z.string(),
      toBePaidOut: z.boolean().nullable(),
      paymentAmount: z.string(),
      paymentFrequency: z.string().nullable(),
    })
  ),
  incomeDetails: z.object({
    startDate: z.string(),
    incomeAmount: z.string(),
    incomePeriod: z.string().nullable(),
    splitRentalIncome: z.boolean().nullable(),
    primaryApplicant: z.object({
      percentage: z.string(),
      amount: z.string(),
    }),
  }),
});

export type AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType = z.infer<
  typeof assetsAndLiabilitiesMortgageOwnerOccupiedFormSchema
>;
