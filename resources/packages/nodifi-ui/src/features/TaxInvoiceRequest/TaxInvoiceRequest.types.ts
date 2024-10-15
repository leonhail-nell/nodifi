export interface TaxInvoiceRequestProps {
  application: string;
}

export const TaxInvoiceRequestInvoiceTo = {
  Customer: 'Customer',
  Lender: 'Lender',
} as const;
export type KeyOfTaxInvoiceRequestInvoiceTo = keyof typeof TaxInvoiceRequestInvoiceTo;
export type TypeOfTaxInvoiceRequestInvoiceTo = (typeof TaxInvoiceRequestInvoiceTo)[KeyOfTaxInvoiceRequestInvoiceTo];
