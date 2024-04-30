import { partySchema } from '@/schemas';
import { removeNonNumeric } from '@/utils';
import { z } from 'zod';

export const leaseSchema = z.object({
  address: z.string(),
  lettableArea: z.string().transform(removeNonNumeric),
  annualRent: z.string().transform(removeNonNumeric),
  remainingTerm: z.string().transform(removeNonNumeric),
});

export const weightedAverageLeaseExpiryFormSchema = z.object({
  selectedBusiness: partySchema.optional(),
  name: z.string(),
  description: z.string(),
  leases: z.array(leaseSchema),
});

export type WeightedAverageLeaseExpiryFormSchemaType = z.infer<typeof weightedAverageLeaseExpiryFormSchema>;
