import { applicationOwnerSchema } from '@/schemas';
import z from 'zod';

export const createApplicationSchema = z.object({
  applicationOwner: applicationOwnerSchema,
  confirmBusiness: z
    .boolean({
      required_error: 'Please confirm the asset being purchased is for more than 50% business use.',
    })
    .refine((val) => val === true, {
      message: 'Please confirm the asset being purchased is for more than 50% business use.',
    }),
  loanType: z.string().min(1, {
    message: 'Loan Type is required',
  }),
});

export type CreateApplicationSchemaSchemaType = z.infer<typeof createApplicationSchema>;
