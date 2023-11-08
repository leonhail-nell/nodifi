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
}

export interface BrokerageAndOriginationFeeInvoiceProps {
  applicationGuid: string;
  onClickPreview: (payload: BrokerageAndOriginationFeeInvoicePayload) => void;
  onClickDownload: (payload: BrokerageAndOriginationFeeInvoicePayload) => void;
}
