import z from 'zod';
import { brokerageAndOriginationInvoiceFormSchema } from './BrokerageAndOriginationInvoiceForm.schema';
import { payeeDetailsFormSchema } from './PayeeDetailsForm.schema';

export const brokerageAndOriginationInvoiceSchema = z.object({
  brokerageAndOriginationFeeInvoiceForm: brokerageAndOriginationInvoiceFormSchema,
  payeeDetailsForm: payeeDetailsFormSchema,
});

export type BrokerageAndOriginationInvoiceSchemaType = z.infer<typeof brokerageAndOriginationInvoiceSchema>;
