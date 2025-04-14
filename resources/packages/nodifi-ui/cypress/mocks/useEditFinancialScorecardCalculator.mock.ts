import { HttpResponse, http } from 'msw';
import { application, financialScorecardCalculator } from '../fixtures';

export const useEditFinancialScorecardCalculator = [
  http.patch(
    `http://localhost/applications/${application.get.guid}/forms/calculators/${financialScorecardCalculator.get.default.id}`,
    () => {
      return HttpResponse.json(financialScorecardCalculator.patch);
    }
  ),
];
