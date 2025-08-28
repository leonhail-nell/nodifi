import z from 'zod';

export const insightsFormSchema = z
  .object({
    interactionType: z.enum(['create-new', 'use-existing']),
    model: z.string(),
    knowledgeBase: z.string(),
    existingInteraction: z.string(),
  })
  .superRefine((data, ctx) => {
    if (data.interactionType === 'create-new') {
      if (data.model === '') {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Please select a model',
          path: ['model'],
        });
      }
      if (data.knowledgeBase === '') {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Please select a knowledge base',
          path: ['knowledgeBase'],
        });
      }
    }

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
