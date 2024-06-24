import { TypeOfTaxInvoiceRequestInvoiceTo } from '@/features';

export interface TaxInvoiceRequestCopyProps {
  invoiceTo: TypeOfTaxInvoiceRequestInvoiceTo;
  replyTo: App.Data.UserListData;
  customer?: App.Data.Document.CustomerData | null;
  lender?: App.Data.LenderData;
}
