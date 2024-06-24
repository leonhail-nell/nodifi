import z from 'zod';

export const individualIncomeDetailsFormSchema = z.object({
  individualIncomeDetails: z.object({
    incomeAmount: z.string(),
    incomePeriod: z.string().nullable(),
    noIncomeReason: z.string().nullable(),
    additionalComments: z.string(),
    otherBenefitDescription: z.string(),
  }),
});

export type IndividualIncomeDetailsFormSchemaType = z.infer<typeof individualIncomeDetailsFormSchema>;
