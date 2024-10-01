import { TypeOfTaxInvoiceRequestInvoiceTo } from '@/features';

export interface TaxInvoiceRequestCopyProps {
  invoiceTo: TypeOfTaxInvoiceRequestInvoiceTo;
  replyTo: App.Data.UserListData | null;
  customer?: App.Data.Document.CustomerData | null;
  lender?: App.Data.LenderData;
}
