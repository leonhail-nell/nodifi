import { financialScorecardCalculator } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useFinancialScorecard = [
  http.post(`http://localhost/calculators/financial-scorecard`, () => {
    return HttpResponse.json(financialScorecardCalculator.post);
  }),
];
