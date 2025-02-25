import { application, creditPaper } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useUpdateCreditPaper = [
  http.patch(`http://localhost/applications/${application.get.guid}/forms/credit-papers/${creditPaper.get.id}`, () => {
    return HttpResponse.json(creditPaper.patch);
  }),
];
