import { QuoteType } from '@/constants';
import z from 'zod';

export const templateDetailsFormSchema = z.object({
  loanPurpose: z.nativeEnum(QuoteType),
  name: z.string().min(1, 'Template Name required').max(32),
  description: z.string().min(1, 'Template Description required').max(64),
});

export type TemplateDetailsFormSchemaType = z.infer<typeof templateDetailsFormSchema>;
