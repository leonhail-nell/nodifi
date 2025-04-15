import z from 'zod';
import { removeNonNumeric } from '../utils';

export const questionnaireBlockSchema = z.object({
  initialRequirements: z.string(),
  customerBackground: z.string(),
  businessStrategy: z.string(),
  managementExperience: z.string(),
  numberOfEmployees: z.string().transform(removeNonNumeric),
});

export type QuestionnaireBlockSchemaType = z.infer<typeof questionnaireBlockSchema>;
