import { basCalculator } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useBASCalculator = [
  http.post('http://localhost/calculators/business-activity-statement', () => {
    return HttpResponse.json(basCalculator.get);
  }),
];
