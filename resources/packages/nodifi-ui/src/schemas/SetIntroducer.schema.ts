import { EnumsLeadsSource } from '@nodifi/types';
import z from 'zod';

export const setIntroducerSchema = z.object({
  leadSource: z.enum(EnumsLeadsSource).nullable().optional(),
  introducerGroupId: z.string().nullable().optional(),
  introducerUserId: z.string().nullable().optional(),
  introducerSupportUserId: z.string().nullable().optional(),
});

export type SetIntroducerSchemaType = z.infer<typeof setIntroducerSchema>;
