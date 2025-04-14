import { http, HttpResponse } from 'msw';
import { basCalculator } from '../fixtures';

export const useBASCalculator = [
  http.post('http://localhost/calculators/business-activity-statement', () => {
    return HttpResponse.json(basCalculator.get);
  }),
];
