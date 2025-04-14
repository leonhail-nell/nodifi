import { t } from '@nodifi/i18n';
import z from 'zod';

export const topSixLenderSchema = z
  .object({
    lenderOne: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Lender One' }) }),
    lenderTwo: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Lender Two' }) }),
    lenderThree: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Lender Three' }) }),
    lenderFour: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Lender Four' }) }),
    lenderFive: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Lender Five' }) }),
    lenderSix: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Lender Six' }) }),
  })
  .superRefine((data, ctx) => {
    const fieldsWithDuplicatedValues = Object.entries(data).reduce<string[]>((acc, [currentKey, currentValue]) => {
      const duplicateKeys = Object.entries(data)
        .filter(([key, value]) => value === currentValue && key !== currentKey)
        .map(([key]) => key);

      // If duplicates exist, add the current key to the list
      if (duplicateKeys.length > 0 && !acc.includes(currentKey)) {
        acc.push(currentKey);
      }

      return acc;
    }, []);

    fieldsWithDuplicatedValues.forEach((field) => {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('common.alreadySelected', { ns: 'fields', field: 'Lender' }),
        path: [field],
      });
    });
  });

export type TopSixLenderSchemaType = z.infer<typeof topSixLenderSchema>;
