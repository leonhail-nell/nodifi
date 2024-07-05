import { isValidAustralianPhoneNumber } from '@/utils';
import { t } from 'i18next';
import z from 'zod';

export const createReferralFormSchema = z
  .object({
    loanAmount: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Loan Amount' }) }),
    isForBusiness: z.boolean({
      required_error: t('common.required', { ns: 'fields', field: 'Business Use' }),
    }),
    loanPurpose: z.string().or(z.literal('')),
    isNovatedLease: z.boolean().nullable(),
    employerName: z.string(),
    submissionNotes: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Submission Notes' }) }),
    firstName: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'First Name' }) }),
    lastName: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Last Name' }) }),
    mobileNumber: z
      .string()
      .min(1, {
        message: t('common.required', { ns: 'fields', field: 'Mobile Number' }),
      })
      .refine(isValidAustralianPhoneNumber, { message: t('string.mobileNumber', { ns: 'fields' }) }),
    otherContactNumber: z
      .string()
      .refine(isValidAustralianPhoneNumber, { message: t('string.mobileNumber', { ns: 'fields' }) })
      .or(z.literal('')),
    email: z.string().email(),
    hasClientsConsent: z
      .boolean({ message: t('common.required', { ns: 'fields', field: 'Confirming the client has consented' }) })
      .refine((val) => val, {
        message: t('common.required', { ns: 'fields', field: 'Confirming the client has consented' }),
      }),
  })
  .superRefine(({ isNovatedLease, employerName }, ctx) => {
    if (isNovatedLease && !employerName) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('common.required', { ns: 'fields', field: 'Employer Name' }),
        path: ['employerName'],
      });
    }
  });

export type CreateReferralFormSchemaType = z.infer<typeof createReferralFormSchema>;
