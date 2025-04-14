import { http, HttpResponse } from 'msw';
import { lenders } from '../fixtures';

export const useServiceabilityCalculator = [
  http.post('http://localhost/servicing-calculator', () => {
    return HttpResponse.json(lenders.get);
  }),
];
