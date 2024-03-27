import { Owner } from '@/constants';
import z from 'zod';

export const applicationOwnerSchema = z.object({
  owner: z.nativeEnum(Owner),
  groupId: z.string().min(1),
  ownerId: z.string().min(1),
});

export type ApplicationOwnerSchemaType = z.infer<typeof applicationOwnerSchema>;
