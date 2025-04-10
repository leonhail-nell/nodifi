import { application, secondaryLender } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetBidSecondaryLender = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/bid/secondary-lender`, () => {
    return HttpResponse.json(secondaryLender.get);
  }),
];
