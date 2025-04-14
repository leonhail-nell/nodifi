import { HttpResponse, http } from 'msw';
import { application, bid } from '../fixtures';

export const useGetBidDetails = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/bid`, () => {
    return HttpResponse.json(bid.get);
  }),
];
