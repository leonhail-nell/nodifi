import { NodifiEnumKindsLiability } from '@/types/enums';
import { z } from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';

export const assetsAndLiabilitiesPropertyInvestmentFormSchema = z.object({
  assignTo: z.array(z.string()).min(1, { message: 'Assigned to is required' }),
  assetDetails: z.object({
    kind: z.string(),
    assetValue: z.string(),
    address: addressFieldFormSchema,
  }),
  liabilityDetails: z.array(
    z.object({
      kind: z.union([
        z.literal(NodifiEnumKindsLiability.LineOfCreditSecured),
        z.literal(NodifiEnumKindsLiability.MortgageInvestment),
      ]),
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

export type AssetsAndLiabilitiesPropertyInvestmentFormSchemaType = z.infer<
  typeof assetsAndLiabilitiesPropertyInvestmentFormSchema
>;
