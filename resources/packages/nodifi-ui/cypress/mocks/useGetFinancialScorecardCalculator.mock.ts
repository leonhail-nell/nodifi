import { application, financialScorecardCalculator } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetFinancialScorecardCalculator = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/calculators/${financialScorecardCalculator.get.id}`,
    () => {
      return HttpResponse.json(financialScorecardCalculator.get);
    }
  ),
];
