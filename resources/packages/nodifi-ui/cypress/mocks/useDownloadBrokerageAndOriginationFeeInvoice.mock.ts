import { application } from '@cy/fixtures';
import { EnumsDocument } from '@nodifi/types';
import { HttpResponse, http } from 'msw';

export const useDownloadBrokerageAndOriginationFeeInvoice = [
  http.get(`http://localhost/documents/brokerage-and-origination-invoice/download`, () => {
    return HttpResponse.json({});
  }),
  http.get(`http://localhost/applications/${application.get.guid}/enablement/files`, () => {
    return HttpResponse.json([
      EnumsDocument.TaxInvoiceRequest,
      EnumsDocument.CreditProposalDisclosureDocument,
      EnumsDocument.BestInterestDutyDocument,
    ]);
  }),
];
