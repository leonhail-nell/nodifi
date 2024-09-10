import { NodifiEnumApplicantType } from '@/types/enums';
import { z } from 'zod';

export const changeApplicationTypeSchema = z.object({
  type: z.nativeEnum(NodifiEnumApplicantType).nullable(),
  isForBusinessUse: z.boolean(),
});

export type ChangeApplicationTypeSchemaType = z.infer<typeof changeApplicationTypeSchema>;
