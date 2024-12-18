import { customer } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useCustomer = [
  http.get(`http://localhost/documents/tax-invoice-request/customer`, () => {
    return HttpResponse.json(customer.get);
  }),
];
