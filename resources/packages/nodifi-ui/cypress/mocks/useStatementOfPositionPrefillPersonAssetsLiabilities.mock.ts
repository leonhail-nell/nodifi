import { HttpResponse, http } from 'msw';
import { application, calculatorApplicants, statementOfPosition } from '../fixtures';

export const useStatementOfPositionPrefillPersonAssetsLiabilities = [
  http.patch(
    `http://localhost/applications/${application.get.guid}/forms/feasibility/statement-of-position/people/${calculatorApplicants.get.statementOfPosition.availableApplicants.at(1)?.id}/prefill-input`,
    () => {
      return HttpResponse.json(statementOfPosition.input.get.mergedInput);
    }
  ),
];
