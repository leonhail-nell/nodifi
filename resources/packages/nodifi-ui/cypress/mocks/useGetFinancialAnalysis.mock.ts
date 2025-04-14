import { HttpResponse, http } from 'msw';
import { application, financialAnalysis, roleTree } from '../fixtures';

export const useGetFinancialAnalysis = [
  http.get(
    `http://localhost/applications/${application.get.guid}/forms/discovery/financial-scorecard/${roleTree.get.financialScorecardId}/financial-analysis`,
    () => {
      return HttpResponse.json(financialAnalysis.get);
    }
  ),
];
