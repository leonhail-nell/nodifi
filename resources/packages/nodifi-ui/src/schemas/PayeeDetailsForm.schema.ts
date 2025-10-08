import { t } from '@nodifi/i18n';
import { isValidAccountNumber, isValidBSB } from '@nodifi/utils';
import z from 'zod';

export const payeeDetailsFormSchema = z
  .object({
    accountName: z.string().min(1, { message: t('common.required', { ns: 'fields', field: 'Account Name' }) }),
    accountBsb: z
      .string()
      .min(1, { message: t('common.required', { ns: 'fields', field: 'BSB' }) })
      .refine(isValidBSB, { message: t('string.bsb', { ns: 'fields' }) }),
    accountNumber: z
      .string()
      .min(1, { message: t('common.required', { ns: 'fields', field: 'Account Number' }) })
      .refine(isValidAccountNumber, { message: t('string.accountNumber', { ns: 'fields' }) }),
  })
  .nullable();

export type PayeeDetailsFormSchemaType = z.infer<typeof payeeDetailsFormSchema>;
