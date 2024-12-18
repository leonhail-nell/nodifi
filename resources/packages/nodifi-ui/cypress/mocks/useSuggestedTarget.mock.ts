import { suggestedTarget } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useSuggestedTarget = [
  http.get(`http://localhost/documents/brokerage-and-origination-invoice/suggested-target`, () => {
    return HttpResponse.json(suggestedTarget.get);
  }),
];
