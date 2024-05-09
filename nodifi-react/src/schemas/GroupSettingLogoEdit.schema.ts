import { GroupLogoAcceptedFileType, GroupLogoMaxSize } from '@/constants';
import z from 'zod';

export const groupSettingLogoEditSchema = z
  .object({
    logoName: z.string(),
    size: z.number(),
    type: z.string(),
  })
  .superRefine(({ size, type }, ctx) => {
    if (!size || size > GroupLogoMaxSize) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Maximum file size: 512KB.',
        path: ['logoName'],
      });
    }

    if (type && !GroupLogoAcceptedFileType.includes(type)) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Supported file types: PNG, JPG, SVG',
        path: ['logoName'],
      });
    }
  });

export type GroupSettingLogoEditSchemaType = z.infer<typeof groupSettingLogoEditSchema>;
