import { t } from '@nodifi/i18n';
import { isValidAustralianPhoneNumber } from '@nodifi/utils';
import { z } from 'zod';

export const editIndividualIntroducerSchema = z.object({
  introducer: z.boolean(),
  introducerSupport: z.boolean(),
  email: z.string().email({ message: t('common.invalidFormat', '', { ns: 'fields', field: 'Email' }) }),
  phone: z.string().refine(isValidAustralianPhoneNumber, {
    message: t('common.invalidFormat', '', { ns: 'fields', field: 'Phone' }),
  }),
});

export type EditIndividualIntroducerSchemaType = z.infer<typeof editIndividualIntroducerSchema>;
