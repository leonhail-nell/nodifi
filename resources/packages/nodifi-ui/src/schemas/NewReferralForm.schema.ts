import { isValidAustralianPhoneNumber } from '@/utils';
import { t } from 'i18next';
import z from 'zod';

export const newReferralFormSchema = z
  .object({
    newReferralForm: z.object({
      loanAmount: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Loan Amount' }) }),
      isBusinessUse: z
        .boolean({
          required_error: t('common.required', { ns: 'fields', field: 'Business Use' }),
        })
        .nullable(),
      loanType: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Loan Type' }) }),
      isNovatedLease: z.boolean().nullable(),
      employerName: z.string().nullable(),
      submissionNotes: z
        .string()
        .min(1, { message: t('common.required', { ns: 'fields', field: 'Submission Notes' }) }),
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
      isSupplyClientDetails: z
        .boolean({
          required_error: t('common.required', { ns: 'fields', field: 'Client Details' }),
        })
        .nullable(),
    }),
  })
  .superRefine(({ newReferralForm }, ctx) => {
    if (newReferralForm.isNovatedLease && !newReferralForm.employerName) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('common.required', { ns: 'fields', field: 'Employer Name' }),
        path: ['employerName'],
      });
    }
  });

export type NewReferralFormSchemaType = z.infer<typeof newReferralFormSchema>;
