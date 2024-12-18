import { lenders } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useServiceabilityCalculator = [
  http.post('http://localhost/servicing-calculator', () => {
    return HttpResponse.json(lenders.get);
  }),
];
