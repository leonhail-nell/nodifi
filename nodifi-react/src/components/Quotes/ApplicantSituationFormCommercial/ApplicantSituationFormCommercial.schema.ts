import {
  NodifiEnumValuesCreditStatus,
  NodifiEnumValuesEmploymentJobStatus,
  NodifiEnumValuesIncomeVerificationMethod,
  NodifiEnumValuesResidentialSituation,
} from '@/types/enums';
import { z } from 'zod';

export const applicantSituationFormCommercialSchema = z
  .object({
    incomeVerificationMethod: z.nativeEnum(NodifiEnumValuesIncomeVerificationMethod, {
      required_error: 'Income Verification Method required',
    }),
    businessType: z.string().min(1, 'Business Type required').optional(),
    abnRegisteredDate: z.date({
      required_error: 'ABN Registered Date required',
    }),
    employmentType: z.nativeEnum(NodifiEnumValuesEmploymentJobStatus, {
      required_error: 'Employment Type required',
    }),
    gstRegistrationDate: z
      .date({
        required_error: 'GST Registration Date required',
      })
      .optional(),
    isGstRegistered: z.boolean({
      required_error: 'Is GST Registered required',
    }),
    residentialStatus: z.nativeEnum(NodifiEnumValuesResidentialSituation, {
      required_error: 'Residential Status required',
    }),
    hasInvestmentProperty: z.boolean({
      required_error: 'Has Investment Property required',
    }),
    creditDefaults: z.nativeEnum(NodifiEnumValuesCreditStatus, {
      required_error: 'Credit Defaults required',
    }),
    bankruptcyClaimed: z.boolean({
      required_error: 'Bankruptcy claimed required',
    }),
    hasCreditScore: z.boolean({
      required_error: 'Has Credit Score required',
    }),
    creditScore: z.string().min(1, 'Credit Score required').optional(),
  })
  .superRefine((value, ctx) => {
    if (value.hasCreditScore && !value.creditScore) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Credit Score required',
        path: ['creditScore'],
      });
    }

    if (value.isGstRegistered && !value.gstRegistrationDate) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'GST Registration Date required',
        path: ['creditScore'],
      });
    }
  });

export type ApplicantSituationFormCommercialSchemaType = z.infer<typeof applicantSituationFormCommercialSchema>;
