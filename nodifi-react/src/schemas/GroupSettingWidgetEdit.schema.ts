import z from 'zod';

export const groupSettingWidgetEditSchema = z.object({
  customerDiscountRate: z.string(),
  originationFee: z.string(),
  owner: z.string().optional(),
  target: z.string().optional(),
});

export type GroupSettingWidgetEditSchemaType = z.infer<typeof groupSettingWidgetEditSchema>;
