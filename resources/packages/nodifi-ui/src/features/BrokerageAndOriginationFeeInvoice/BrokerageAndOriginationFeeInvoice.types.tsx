import {
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget,
  TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType,
} from '@nodifi/types';

export type BrokerageAndOriginationInvoiceDownloadType = 'Preview' | 'Download';

export interface BrokerageAndOriginationFeeInvoicePayload {
  invoiceType: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceType | null;
  lenderSlug: string;
  invoiceTo: TypeOfEnumsDocumentsBrokerageAndOriginationInvoiceTarget;
  invoiceDate: Date | null;
  invoiceReference: string;
  lineItemDescription: string;
  priceIncGst: string;
  accountName?: string;
  accountBsb?: string;
  accountNumber?: string;
}

export interface BrokerageAndOriginationFeeInvoiceProps {
  application: string;
  onClickPreview: (payload: BrokerageAndOriginationFeeInvoicePayload) => void;
  onClickDownload: (payload: BrokerageAndOriginationFeeInvoicePayload) => void;
}
