import { t } from '@nodifi/i18n';
import { EquifaxEnumsCollateralClass } from '@nodifi/types';
import z from 'zod';

export const EquifaxPPSRSearchSchema = z
  .object({
    collateralClass: z.nativeEnum(EquifaxEnumsCollateralClass, { required_error: 'Collateral Class is required' }),
    numberType: z.string().optional().nullable(),
    searchTerm: z.string(),
  })
  .superRefine((data, ctx) => {
    const serialNumberLabel = t(`serialNumberLabel.${data.collateralClass}`, { ns: 'equifax' });

    if (!data.searchTerm) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: `${serialNumberLabel} is required`,
        path: ['searchTerm'],
      });
    }

    if (data.searchTerm.length < 5) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: `${serialNumberLabel} must be at least 5 characters`,
        path: ['searchTerm'],
      });
    }
  });

export type EquifaxPPSRSearchSchemaType = z.infer<typeof EquifaxPPSRSearchSchema>;
