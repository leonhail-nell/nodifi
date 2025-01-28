import { application, financialAnalysis, roleTree } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useUpdateFinancialAnalysis = [
  http.patch(
      `http://localhost/applications/${application.get.guid}/forms/discovery/financial-scorecard/${roleTree.get.financialScorecardId}/financial-analysis`,
      () => {
        return HttpResponse.json(financialAnalysis.patch);
      }
    )
];
