import { HttpResponse, http } from 'msw';
import { suggestedTarget } from '../fixtures';

export const useSuggestedTarget = [
  http.get(`http://localhost/documents/brokerage-and-origination-invoice/suggested-target`, () => {
    return HttpResponse.json(suggestedTarget.get);
  }),
];
