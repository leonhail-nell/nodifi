import { z } from 'zod';

export const configurePrintApplicationForBusinessSchema = z.object({
  applicationSummary: z.boolean(),
  securities: z.boolean(),
  references: z.boolean(),
  structures: z.array(z.object({ id: z.string(), checked: z.boolean() })),
  businesses: z.array(
    z.object({ id: z.string(), checked: z.boolean(), income: z.boolean(), assetsAndLiabilities: z.boolean() })
  ),
  people: z.array(
    z.object({
      id: z.string(),
      checked: z.boolean(),
      creditDetails: z.boolean(),
      addressHistory: z.boolean(),
      income: z.boolean(),
      assetsAndLiabilities: z.boolean(),
      expenses: z.boolean(),
    })
  ),
});

export type ConfigurePrintApplicationForBusinessSchemaType = z.infer<typeof configurePrintApplicationForBusinessSchema>;
