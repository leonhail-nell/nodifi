import { HttpResponse, http } from 'msw';
import { application, bid } from '../fixtures';

export const useUpdateBidDetails = [
  http.patch(`http://localhost/applications/${application.get.guid}/enablement/bid`, () => {
    return HttpResponse.json(bid.patch);
  }),
];
