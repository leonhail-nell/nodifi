import { t } from '@nodifi/i18n';
import z from 'zod';
import { addressFieldFormSchema } from './AddressField.schema';

export const individualIncomeEmployerDetailsFormSchema = z.object({
  individualIncomeEmployerDetails: z.object({
    employerName: z.string(),
    abn: z
      .string()
      .length(11, t('maskedNumber.abn', { ns: 'fields' }))
      .or(z.literal('')),
    natureOfBusiness: z.string(),
    address: addressFieldFormSchema,
    contactPerson: z.object({
      name: z.string(),
      landline: z.string(),
      directMobile: z.string(),
    }),
    baseSalary: z.object({
      netStandardPay: z.string(),
      incomePeriod: z.string().nullable(),
      grossAnnualIncome: z.string(),
    }),
    additionalPackageElements: z.object({
      overtimePay: z.string(),
      bonus: z.string(),
      commission: z.string(),
      workAllowance: z.string(),
    }),
  }),
});

export type IndividualIncomeEmployerDetailsFormSchemaType = z.infer<typeof individualIncomeEmployerDetailsFormSchema>;
