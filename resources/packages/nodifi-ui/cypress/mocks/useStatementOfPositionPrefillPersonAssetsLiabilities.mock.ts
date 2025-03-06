import { application, calculatorApplicants, statementOfPosition } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useStatementOfPositionPrefillPersonAssetsLiabilities = [
  http.patch(
    `http://localhost/applications/${application.get.guid}/forms/feasibility/statement-of-position/people/${calculatorApplicants.get.statementOfPosition.availableApplicants.at(1)?.id}/prefill-input`,
    () => {
      return HttpResponse.json(statementOfPosition.input.get.mergedInput);
    }
  ),
];
