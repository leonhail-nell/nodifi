import { HttpResponse, http } from 'msw';
import { application, financialScorecardCalculator } from '../fixtures';

export const useGetFinancialScorecardCalculator = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/calculators/${financialScorecardCalculator.get.default.id}`,
    () => {
      return HttpResponse.json(financialScorecardCalculator.get);
    }
  ),
];
