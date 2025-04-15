import { z } from 'zod';
import { applicationOwnerSchema } from './ApplicationOwner.schema';

export const createCreditPaperSchema = z.object({
  applicationOwner: applicationOwnerSchema,
});

export type CreateCreditPaperSchemaType = z.infer<typeof createCreditPaperSchema>;
