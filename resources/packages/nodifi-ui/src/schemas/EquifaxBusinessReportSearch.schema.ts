import { t } from '@nodifi/i18n';
import { EquifaxEnumsOrganisationSearchMethod } from '@nodifi/types';
import { isValidABN, isValidACN } from '@nodifi/utils';
import { z } from 'zod';

export const EquifaxBusinessReportSearchSchema = z
  .object({
    searchValue: z.string(),
    searchMethod: z.nativeEnum(EquifaxEnumsOrganisationSearchMethod),
  })
  .superRefine((data, ctx) => {
    if (data.searchMethod === EquifaxEnumsOrganisationSearchMethod.Abn && !isValidABN(data.searchValue)) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('string.abn', { ns: 'fields' }),
        path: ['searchValue'],
      });
    }
    if (data.searchMethod === EquifaxEnumsOrganisationSearchMethod.Acn && !isValidACN(data.searchValue)) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('string.acn', { ns: 'fields' }),
        path: ['searchValue'],
      });
    }
  });

export type EquifaxBusinessReportSearchSchemaType = z.infer<typeof EquifaxBusinessReportSearchSchema>;
