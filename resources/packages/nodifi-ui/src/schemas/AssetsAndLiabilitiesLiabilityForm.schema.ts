import { z } from 'zod';

export const assetsAndLiabilitiesLiabilityFormSchema = z.object({
  assignTo: z.array(z.string()).min(1),
  liabilityDetails: z.object({
    description: z.string(),
    amountOwing: z.string(),
    creditLimit: z.string(),
    amountFinanced: z.string(),
    financialInstitution: z.string().nullable(),
    otherInstitution: z.string(),
    toBePaidOut: z.boolean().nullable(),
    paymentAmount: z.string(),
    paymentFrequency: z.string().nullable(),
  }),
});

export type AssetsAndLiabilitiesLiabilityFormSchemaType = z.infer<typeof assetsAndLiabilitiesLiabilityFormSchema>;
