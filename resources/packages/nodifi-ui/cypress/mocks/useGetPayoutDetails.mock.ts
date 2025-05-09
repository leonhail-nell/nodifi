import { HttpResponse, http } from 'msw';
import { application } from '../fixtures';

export const useGetPayoutDetails = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/payout-details`, () => {
    return HttpResponse.json({
      payoutQuote: null,
      actualPayoutAmount: null,
      payoutExpiry: null,
      actualPayoutDate: null,
    });
  }),
];
