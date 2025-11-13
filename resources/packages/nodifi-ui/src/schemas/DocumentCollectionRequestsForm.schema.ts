import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { isValidAustralianMobileNumber, isValidEmail } from '@nodifi/utils';
import { z } from 'zod';

const documentRequestFormSchema = z
  .object({
    name: z.string().optional(),
    type: z.nativeEnum(DocumentCollectionEnumsDocumentType),
    description: z.string().optional(),
  })
  .superRefine((value, ctx) => {
    if (value.type === DocumentCollectionEnumsDocumentType.Custom) {
      if (!value.name) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: 'Name is required',
          path: ['name'],
        });
      }
    }
  });

export const subjectsDocumentRequestFormSchema = z.object({
  id: z.string(),
  name: z.string(),
  type: z.string(),
  requestedDocuments: z.array(documentRequestFormSchema),
});

export const documentCollectionRequestsFormSchema = z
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

export type SubjectsDocumentRequestFormSchema = z.infer<typeof subjectsDocumentRequestFormSchema>;
export type DocumentCollectionRequestsFormSchemaType = z.infer<typeof documentCollectionRequestsFormSchema>;
