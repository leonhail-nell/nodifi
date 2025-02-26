import { application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useLoanPayloutDetails = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/payout-details`, () => {
    return HttpResponse.json({
      payoutQuote: null,
      actualPayoutAmount: null,
      payoutExpiry: null,
      actualPayoutDate: null,
    });
  }),
  http.patch(`http://localhost/applications/${application.get.guid}/enablement/payout-details`, () => {
    return HttpResponse.json({
      quotedPayoutAmount: '3000.00',
      quotedPayoutExpiryDate: '2025-02-06T00:00:00.000Z',
      actualPayoutAmount: '4000.00',
      actualPayoutDate: '2030-02-25T00:00:00.000Z',
    });
  }),
];
