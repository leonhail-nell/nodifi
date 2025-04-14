import { t } from '@nodifi/i18n';
import { EnumsApplicationsProductType, NodifiEnumApplicantType } from '@nodifi/types';
import { z } from 'zod';

export const createCoPilotApplicationSchema = z
  .object({
    applicantType: z.nativeEnum(NodifiEnumApplicantType),
    productType: z.nativeEnum(EnumsApplicationsProductType),
    firstName: z.string(),
    lastName: z.string(),
    legalEntityName: z.string(),
  })
  .superRefine(({ applicantType, firstName, lastName, legalEntityName }, ctx) => {
    if (applicantType === NodifiEnumApplicantType.Person) {
      if (firstName.length === 0) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: t('common.required', { ns: 'fields', field: 'First Name' }),
          path: ['firstName'],
        });
      }

      if (lastName.length === 0) {
        ctx.addIssue({
          code: z.ZodIssueCode.custom,
          message: t('common.required', { ns: 'fields', field: 'Last Name' }),
          path: ['lastName'],
        });
      }

      return;
    }

    if (applicantType === NodifiEnumApplicantType.Business && legalEntityName.length === 0)
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('common.required', { ns: 'fields', field: 'Legal Entity Name' }),
        path: ['legalEntityName'],
      });
  });

export type CreateCoPilotApplicationSchemaType = z.infer<typeof createCoPilotApplicationSchema>;
