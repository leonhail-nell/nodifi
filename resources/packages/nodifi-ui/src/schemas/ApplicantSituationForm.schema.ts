import {
  NodifiEnumValuesCreditStatus,
  NodifiEnumValuesEmploymentJobStatus,
  NodifiEnumValuesResidentialSituation,
} from '@nodifi/types';
import z from 'zod';

export const applicantSituationFormSchema = z
  .object({
    dateOfBirth: z
      .date({
        error: 'Date Of Birth required',
      })
      .optional(),
    employmentType: z.nativeEnum(NodifiEnumValuesEmploymentJobStatus, {
      error: 'Employment Type required',
    }),
    residentialStatus: z.nativeEnum(NodifiEnumValuesResidentialSituation, {
      error: 'Residential Status required',
    }),
    hasInvestmentProperty: z.boolean().optional(),
    creditDefaults: z.nativeEnum(NodifiEnumValuesCreditStatus, {
      error: 'Credit Defaults required',
    }),
    bankruptcyClaimed: z.boolean({
      error: 'Bankruptcy Claimed required',
    }),
    hasCreditScore: z.boolean({
      error: 'Credit Score Known required',
    }),
    creditScore: z.string().optional(),
  })
  .superRefine((value, ctx) => {
    if (
      !(value.residentialStatus === 'Mortgage - Owner Occupied' || value.residentialStatus === 'Own Outright') &&
      value.hasInvestmentProperty === undefined
    ) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Has investment property is required.',
        path: ['hasInvestmentProperty'],
      });
    }

    if (value.hasCreditScore && !value.creditScore) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Credit Score required',
        path: ['creditScore'],
      });
    }
  });

export type ApplicantSituationFormSchemaType = z.infer<typeof applicantSituationFormSchema>;
