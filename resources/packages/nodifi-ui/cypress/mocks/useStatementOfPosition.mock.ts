import { HttpResponse, http } from 'msw';
import { statementOfPosition } from '../fixtures';

export const useStatementOfPosition = [
  http.post(`http://localhost/calculators/statement-of-position`, () => {
    return HttpResponse.json(statementOfPosition.output.initial);
  }),
];
