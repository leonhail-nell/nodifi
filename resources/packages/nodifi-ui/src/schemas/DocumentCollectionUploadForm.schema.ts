import { DocumentCollectionEnumsDocumentType } from '@nodifi/types';
import z from 'zod';

export const documentCollectionUploadFormSchema = z.object({
  files: z.array(
    z.object({
      subjectType: z.union([z.literal('entity'), z.literal('individual')]),
      subjectId: z.string(),
      subjectName: z.string(),
      type: z.nativeEnum(DocumentCollectionEnumsDocumentType),
      name: z.string(),
      file: z.instanceof(File),
    })
  ),
});

export type DocumentCollectionUploadFormSchema = z.infer<typeof documentCollectionUploadFormSchema>;
