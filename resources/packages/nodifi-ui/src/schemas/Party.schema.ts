import { z } from 'zod';

export const partySchema = z.object({
  id: z.string(),
  kind: z.object({
    id: z.string(),
    name: z.string(),
  }),
  name: z.string(),
  hasAssetsOrLiabilities: z.boolean(),
});
