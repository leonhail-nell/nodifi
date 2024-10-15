import z from 'zod';
import { brokerageAndOriginationInvoiceFormSchema } from './BrokerageAndOriginationInvoiceForm.schema';

export const brokerageAndOriginationInvoiceIndexSchema = z.object({
  brokerageAndOriginationFeeInvoiceForm: brokerageAndOriginationInvoiceFormSchema,
});

export type BrokerageAndOriginationInvoiceIndexSchemaType = z.infer<typeof brokerageAndOriginationInvoiceIndexSchema>;
