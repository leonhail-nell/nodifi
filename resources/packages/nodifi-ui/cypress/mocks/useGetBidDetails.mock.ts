import { application, bid } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetBidDetails = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/bid`, () => {
    return HttpResponse.json(bid.get);
  }),
];
