import { z } from 'zod';

export const assetsAndLiabilitiesSchema = z.object({
  category: z.string(),
  parentKind: z.string(),
  kind: z.string(),
});

export type AssetsAndLiabilitiesSchemaType = z.infer<typeof assetsAndLiabilitiesSchema>;
