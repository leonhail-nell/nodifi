import { HttpResponse, http } from 'msw';
import { application } from '../fixtures';

export const useSendBid = [
  http.post(`http://localhost/applications/${application.get.guid}/enablement/bid/send`, () => {
    return HttpResponse.json();
  }),
];
