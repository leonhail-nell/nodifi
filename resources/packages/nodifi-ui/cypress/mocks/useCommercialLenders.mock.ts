import { http, HttpResponse } from 'msw';
import { lenders } from '../fixtures';

export const useCommercialLenders = [
  http.get(`http://localhost/commercial-lenders`, () => {
    return HttpResponse.json(lenders.get.map((lender) => ({ label: lender.name, value: lender.name })));
  }),
];
