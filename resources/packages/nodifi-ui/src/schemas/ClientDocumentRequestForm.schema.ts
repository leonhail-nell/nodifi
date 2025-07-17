import { z } from 'zod';
import { isValidAustralianMobileNumber, isValidEmail } from '../utils';

const documentRequestFormSchema = z.object({
  name: z.string().optional(),
  type: z.string(),
  description: z.string().optional(),
});

const subjectsDocumentRequestFormSchema = z.object({
  id: z.string(),
  name: z.string(),
  requestedDocuments: z.array(documentRequestFormSchema),
});

export const clientDocumentRequestFormSchema = z
  .object({
    recipient: z.string(),
    sendToPhone: z.boolean(),
    isExternal: z.boolean().optional(),
    subjects: z.array(subjectsDocumentRequestFormSchema),
  })
  .superRefine((value, ctx) => {
    if (value.isExternal && !value.recipient) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'No email address or mobile number selected',
        path: ['recipient'],
      });
    }
    if (value.isExternal && !(isValidEmail(value.recipient) || isValidAustralianMobileNumber(value.recipient))) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Invalid email address or mobile number',
        path: ['recipient'],
      });
    }
  });

export type ClientDocumentRequestFormSchemaType = z.infer<typeof clientDocumentRequestFormSchema>;
