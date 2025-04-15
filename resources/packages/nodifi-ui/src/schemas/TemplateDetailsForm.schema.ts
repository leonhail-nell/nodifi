import z from 'zod';
import { QuoteType } from '../constants';

export const templateDetailsFormSchema = z.object({
  loanPurpose: z.nativeEnum(QuoteType),
  name: z.string().min(1, 'Template Name required').max(32),
  description: z.string().max(64),
});

export type TemplateDetailsFormSchemaType = z.infer<typeof templateDetailsFormSchema>;
