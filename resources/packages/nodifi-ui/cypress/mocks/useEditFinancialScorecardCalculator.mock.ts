import { application, financialScorecardCalculator } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useEditFinancialScorecardCalculator = [
  http.patch(`http://localhost/applications/${application.get.guid}/forms/calculators/${financialScorecardCalculator.get.id}`, () => {
    return HttpResponse.json(financialScorecardCalculator.patch);
  }),
];
