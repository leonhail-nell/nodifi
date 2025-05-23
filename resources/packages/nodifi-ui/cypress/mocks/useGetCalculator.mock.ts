import { HttpResponse, http } from 'msw';
import { application, business, calculator, financialScorecardCalculator, roleTree } from '../fixtures';

export const useGetCalculator = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/calculators/${roleTree.get.financialScorecardId}`,
    () => {
      return HttpResponse.json(financialScorecardCalculator.get.default);
    }
  ),
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/calculators/${business.initial.financialScorecardId}`,
    () => {
      return HttpResponse.json(financialScorecardCalculator.get.default);
    }
  ),
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/calculators/${calculator.get.statementOfPosition.id}`,
    () => {
      return HttpResponse.json(calculator.get.statementOfPosition);
    }
  ),
];
