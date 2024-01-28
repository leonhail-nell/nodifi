import z from 'zod';

export const BASCalculatorQuarterSchema = z.object({
  endDate: z.string(),
  totalSales: z.string(),
  totalSalesIncludesGst: z.boolean(),
  totalPurchases: z.string(),
  totalPurchasesIncludesGst: z.boolean(),
  adjustments: z.string(),
  salariesAndWages: z.string(),
});

export const BASCalculatorFormSchema = z.object({
  name: z.string({
    required_error: 'Name Required',
  }),
  description: z.string({
    required_error: 'Description Required',
  }),
  fiscalQuarters: z.array(BASCalculatorQuarterSchema),
});

export type BASCalculatorFormSchemaType = z.infer<typeof BASCalculatorFormSchema>;
export type BASCalculatorQuarterSchemaType = z.infer<typeof BASCalculatorQuarterSchema>;
