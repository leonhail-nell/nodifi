import { applicationOwnerSchema } from '@/schemas';
import { z } from 'zod';

export const createCreditPaperSchema = z.object({
  applicationOwner: applicationOwnerSchema,
});

export type CreateCreditPaperSchemaType = z.infer<typeof createCreditPaperSchema>;
