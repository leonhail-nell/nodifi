import { t } from '@nodifi/i18n';
import { EnumsDocumentsBrokerageAndOriginationInvoiceTarget } from '@nodifi/types';
import { dateInUtc } from '@nodifi/utils';
import { isPast } from 'date-fns';
import z from 'zod';

const lineItemSchema = z.object({
  type: z.string().min(1, t('common.required', { ns: 'fields', field: 'Type' })),
  description: z.string().min(1, t('common.required', { ns: 'fields', field: 'Description' })),
  priceIncGst: z.string().min(1, t('common.required', { ns: 'fields', field: 'Price' })),
});

export const brokerageAndOriginationInvoiceFormSchema = z
  .object({
    invoiceType: z.array(z.string()).min(1, { error: t('common.required', { ns: 'fields', field: 'Invoice Type' }) }),
    lenderSlug: z.string().min(1, { error: t('common.required', { ns: 'fields', field: 'Lender' }) }),
    invoiceTo: z.nativeEnum(EnumsDocumentsBrokerageAndOriginationInvoiceTarget),
    invoiceDate: z
      .date()
      .refine((value) => (value ? isPast(value) : true), { error: t('date.past', { ns: 'fields' }) })
      .or(z.null())
      .transform(dateInUtc),
    invoiceReference: z.string().min(1, t('common.required', { ns: 'fields', field: 'Reference' })),
    lineItems: z.array(lineItemSchema).min(1, { error: t('common.required', { ns: 'fields', field: 'Invoices' }) }),
  })
  .superRefine((value, ctx) => {
    if (!value.invoiceDate) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: t('common.required', { ns: 'fields', field: 'Invoice Date' }),
        path: ['invoiceDate'],
      });
    }
  });

export type BrokerageAndOriginationInvoiceFormSchemaType = z.infer<typeof brokerageAndOriginationInvoiceFormSchema>;
export type lineItemSchemaType = z.infer<typeof lineItemSchema>;
