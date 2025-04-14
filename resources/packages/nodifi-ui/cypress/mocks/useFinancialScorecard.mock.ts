import { HttpResponse, http } from 'msw';
import { financialScorecardCalculator } from '../fixtures';

export const useFinancialScorecard = [
  http.post(`http://localhost/calculators/financial-scorecard`, () => {
    return HttpResponse.json(financialScorecardCalculator.post);
  }),
];
