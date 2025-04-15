import z from 'zod';
import { GroupLogoAcceptedFileTypes, GroupLogoMaxSize } from '../constants';

export const logoUploadSchema = z
  .object({
    logoName: z.string(),
    size: z.number(),
    type: z.string(),
  })
  .superRefine(({ size, type }, ctx) => {
    if (!size || size > GroupLogoMaxSize) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Maximum file size: 2MB.',
        path: ['logoName'],
      });
    }

    if (type && !(GroupLogoAcceptedFileTypes as Readonly<string[]>).includes(type)) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Supported file types: PNG, JPG',
        path: ['logoName'],
      });
    }
  });

export type LogoUploadSchemaType = z.infer<typeof logoUploadSchema>;
