import z from 'zod';

export const questionnaireBlockSchema = z.object({
  initialRequirements: z.string(),
  customerBackground: z.string(),
  businessStrategy: z.string(),
  numberOfEmployees: z.string(),
});

export type QuestionnaireBlockSchemaType = z.infer<typeof questionnaireBlockSchema>;
