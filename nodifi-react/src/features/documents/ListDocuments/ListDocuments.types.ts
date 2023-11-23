import { EnumsDocument, TypeOfEnumsDocument } from '@/types/enums';

export const Descriptions: Partial<Record<TypeOfEnumsDocument, string>> = {
  [EnumsDocument.TaxInvoiceRequest]:
    'Quickly generate email content when requesting a dealer’s tax invoice for a purchase.',
  [EnumsDocument.BrokerageAndOriginationFeeInvoice]:
    'Generates a tax invoice document which can be used for brokerage or origination fees.',
  [EnumsDocument.BestInterestDutyDocument]:
    'A legal agreement that obligates a party to act in the best interests of another party, often in financial or fiduciary contexts.',
  [EnumsDocument.CreditProposalDisclosureDocument]:
    'A formal statement providing detailed information about a proposed credit agreement, typically disclosing the terms, interest rates, fees, and potential risks involved.',
} as const;

export const DocumentsToDisplay: TypeOfEnumsDocument[] = [
  EnumsDocument.TaxInvoiceRequest,
  EnumsDocument.BrokerageAndOriginationFeeInvoice,
];

export interface ListDocumentsProps {
  applicationGuid: string;
  onDocumentClick: (document: TypeOfEnumsDocument) => void;
}
