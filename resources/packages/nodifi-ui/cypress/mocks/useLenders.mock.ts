import { HttpResponse, http } from 'msw';
import { lenders } from '../fixtures';

export const useLenders = [
  http.get(`http://localhost/lenders`, () => {
    return HttpResponse.json(lenders.get);
  }),
];
