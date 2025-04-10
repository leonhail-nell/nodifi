import { application, bid } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useUpdateBidDetails = [
  http.patch(`http://localhost/applications/${application.get.guid}/enablement/bid`, () => {
    return HttpResponse.json(bid.patch);
  }),
];
