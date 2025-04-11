import { EnumsApplicationsApplicationFormType } from '@nodifi/types';
import { z } from 'zod';

export const changeApplicationTypeSchema = z.object({
  type: z.nativeEnum(EnumsApplicationsApplicationFormType),
  isForBusinessUse: z.boolean(),
});

export type ChangeApplicationTypeSchemaType = z.infer<typeof changeApplicationTypeSchema>;
