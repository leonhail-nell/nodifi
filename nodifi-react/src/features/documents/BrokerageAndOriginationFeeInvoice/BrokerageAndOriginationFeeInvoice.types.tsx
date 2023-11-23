import {
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType,
  TypeOfEnumsLenderSlug,
} from '@/types/enums';

export type BrokerageAndOriginationInvoiceDownloadType = 'Preview' | 'Download';

export interface BrokerageAndOriginationFeeInvoicePayload {
  invoiceType: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType;
  lender: TypeOfEnumsLenderSlug;
  invoiceTo: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget;
  invoiceDate: Date;
  invoiceReference: string;
  lineItemDescription: string;
  lineItemPrice: string;
  accountName: string;
  accountBsb: string;
  accountNumber: string;
}

export interface BrokerageAndOriginationFeeInvoiceProps {
  applicationGuid: string;
  onClickPreview: (payload: BrokerageAndOriginationFeeInvoicePayload) => void;
  onClickDownload: (payload: BrokerageAndOriginationFeeInvoicePayload) => void;
}

export interface BrokerageAndOriginationFeeInvoiceForm {
  invoiceType: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType;
  lender: App.Data.LenderData | null;
  invoiceTo: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget | null;
  date: Date;
  reference: string;
  description: string;
  price: string;
  accountName: string;
  accountBsb: string;
  accountNumber: string;
}
