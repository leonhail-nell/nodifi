import z from 'zod';

export const purchasePriceSchema = z.object({
  purchasePrice: z.string(),
  cashDeposit: z.string(),
  tradeInAmount: z.string(),
  tradeInDescription: z.string(),
  payoutAmount: z.string(),
  payoutTo: z.string(),
  gst: z.string(),
  stampDuty: z.string(),
});

export type PurchasePriceSchemaType = z.infer<typeof purchasePriceSchema>;
