import z from 'zod';

export const insightsFormSchema = z
  .object({
    interactionType: z.enum(['create-new', 'use-existing']),
    systemRole: z.string(),
    taskPrompt: z.string(),
    model: z.string(),
    knowledgeBase: z.string(),
    existingInteraction: z.string(),
  })
  .superRefine((data, ctx) => {
    if (data.interactionType === 'use-existing') {
      if (data.existingInteraction === '') {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Please select an existing interaction',
          path: ['existingInteraction'],
        });
      }
    }
  });

export type InsightsFormSchemaType = z.infer<typeof insightsFormSchema>;
