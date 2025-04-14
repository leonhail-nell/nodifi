import { http, HttpResponse } from 'msw';
import { customer } from '../fixtures';

export const useCustomer = [
  http.get(`http://localhost/documents/tax-invoice-request/customer`, () => {
    return HttpResponse.json(customer.get);
  }),
];
