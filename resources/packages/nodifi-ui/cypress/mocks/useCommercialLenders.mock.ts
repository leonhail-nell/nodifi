import { lenders } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useCommercialLenders = [
  http.get(`http://localhost/commercial-lenders`, () => {
    return HttpResponse.json(lenders.get.map((lender) => ({ label: lender.name, value: lender.name })));
  }),
];
