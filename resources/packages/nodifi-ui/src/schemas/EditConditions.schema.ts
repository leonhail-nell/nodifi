import z from 'zod';

export const editConditionsSchema = z.object({
  approvalConditions: z.string().nullable(),
  settlementConditions: z.string().nullable(),
});

export type EditConditionsSchemaType = z.infer<typeof editConditionsSchema>;
