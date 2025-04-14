import { HttpResponse, http } from 'msw';
import { application, creditPaper } from '../fixtures';

export const useUpdateCreditPaper = [
  http.patch(`http://localhost/applications/${application.get.guid}/forms/credit-papers/${creditPaper.get.id}`, () => {
    return HttpResponse.json(creditPaper.patch);
  }),
];
