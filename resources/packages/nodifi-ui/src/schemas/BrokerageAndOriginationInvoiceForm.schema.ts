import { t } from '@nodifi/i18n';
import {
  EnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  EnumsDocumentsBrokerageAndOriginationInvoiceType,
} from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import z from 'zod';

export const brokerageAndOriginationInvoiceFormSchema = z.object({
  invoiceType: z
    .nativeEnum(EnumsDocumentsBrokerageAndOriginationInvoiceType)
    .refine((val) => val !== null, { error: t('common.required', { ns: 'fields', field: 'Invoice Type' }) })
    .nullable(),
  lenderSlug: z.string().min(1, { error: t('common.required', { ns: 'fields', field: 'Lender' }) }),
  invoiceTo: z.nativeEnum(EnumsDocumentsBrokerageAndOriginationInvoiceTarget),
  invoiceDate: z
    .date({ error: t('common.required', { ns: 'fields', field: 'Date' }) })
    .transform(dateInUtc)
    .nullable(),
  invoiceReference: z.string().min(1, t('common.required', { ns: 'fields', field: 'Reference' })),
  lineItemDescription: z.string().min(1, t('common.required', { ns: 'fields', field: 'Description' })),
  priceIncGst: z.string().min(1, t('common.required', { ns: 'fields', field: 'Price' })),
});

export type BrokerageAndOriginationInvoiceFormSchemaType = z.infer<typeof brokerageAndOriginationInvoiceFormSchema>;
