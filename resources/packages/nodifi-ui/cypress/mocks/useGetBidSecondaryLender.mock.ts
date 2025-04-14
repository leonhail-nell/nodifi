import { HttpResponse, http } from 'msw';
import { application, secondaryLender } from '../fixtures';

export const useGetBidSecondaryLender = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/bid/secondary-lender`, () => {
    return HttpResponse.json(secondaryLender.get);
  }),
];
