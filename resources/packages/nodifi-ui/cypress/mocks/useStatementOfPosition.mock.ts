import { statementOfPosition } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useStatementOfPosition = [
  http.post(`http://localhost/calculators/statement-of-position`, () => {
    return HttpResponse.json(statementOfPosition.output.initial);
  }),
];
