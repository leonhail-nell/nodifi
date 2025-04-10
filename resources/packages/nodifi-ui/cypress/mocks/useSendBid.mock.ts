import { application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useSendBid = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/bid/send`, () => {
    return HttpResponse.json();
  }),
];
