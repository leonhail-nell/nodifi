import { lenders } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useLenders = [
  http.get(`http://localhost/lenders`, () => {
    return HttpResponse.json(lenders.get);
  }),
];
